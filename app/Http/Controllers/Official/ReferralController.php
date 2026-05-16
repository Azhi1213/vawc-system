<?php

namespace App\Http\Controllers\Official;

use App\Http\Controllers\Controller;
use App\Models\Referral;
use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReferralController extends Controller
{
    // List of available agencies
    private $agencies = [
        'Philippine National Police (PNP)',
        'Department of Social Welfare and Development (DSWD)',
        'Department of Justice (DOJ)',
        'National Bureau of Investigation (NBI)',
        'Commission on Human Rights (CHR)',
        'Public Attorney\'s Office (PAO)',
        'Department of Health (DOH)',
        'Women and Children Protection Center',
        'Local Government Unit (LGU)',
        'Other Government Agency'
    ];

    /**
     * Display a listing of referrals
     */
    public function index()
    {
        $referrals = Referral::with(['incident', 'referredBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('official.referrals.index', compact('referrals'));
    }

    /**
     * Show the form for creating a new referral
     */
    public function create(Request $request)
    {
        $incident = null;
        if ($request->has('incident_id')) {
            $incident = Incident::findOrFail($request->incident_id);
        }

        $agencies = $this->agencies;

        return view('official.referrals.create', compact('incident', 'agencies'));
    }

    /**
     * Store a newly created referral
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'incident_id' => 'required|exists:incidents,id',
            'agency_name' => 'required|string|max:255',
            'agency_contact' => 'required|string|max:255',
            'referral_reason' => 'required|string',
            'summary' => 'nullable|string',
        ]);

        $validated['referred_by'] = auth()->id();
        $validated['status'] = 'pending';

        if ($request->hasFile('document')) {
            $validated['document_path'] = $request->file('document')->store('referrals', 'public');
        }

        Referral::create($validated);

        $incident = Incident::findOrFail($validated['incident_id']);
        $incident->update([
            'status' => 'referred',
            'status_notes' => "Case referred to {$validated['agency_name']} on " . now()->format('M d, Y')
        ]);

        return redirect()->route('official.referrals.index')
            ->with('success', 'Referral created successfully.');
    }

    /**
     * Display the specified referral
     */
    public function show(Referral $referral)
    {
        $referral->load(['incident.user', 'referredBy']);

        return view('official.referrals.show', compact('referral'));
    }

    /**
     * Show the form for editing the specified referral
     */
    public function edit(Referral $referral)
    {
        $referral->load(['incident', 'referredBy']);
        $agencies = $this->agencies;
        return view('official.referrals.edit', compact('referral', 'agencies'));
    }

    /**
     * Update the specified referral
     */
    public function update(Request $request, Referral $referral)
    {
        $validated = $request->validate([
            'agency_name' => 'required|string|max:255',
            'agency_contact' => 'required|string|max:255',
            'referral_reason' => 'required|string',
            'summary' => 'nullable|string',
            'status' => 'sometimes|string',
            'agency_feedback' => 'nullable|string',
        ]);

        if ($request->hasFile('document')) {
            if ($referral->document_path) {
                Storage::disk('public')->delete($referral->document_path);
            }
            $validated['document_path'] = $request->file('document')->store('referrals', 'public');
        }

        $referral->update($validated);

        return redirect()->route('official.referrals.index')
            ->with('success', 'Referral updated successfully.');
    }

    /**
     * ✅ Update referral status
     */
    public function updateStatus(Request $request, Referral $referral)
    {
        // Validate request
        $validated = $request->validate([
            'status' => 'required|in:pending,accepted,completed',
            'notes' => 'nullable|string|max:1000'
        ]);

        // Authorization
        $this->authorize('update', $referral);

        // Update referral status
        $referral->update([
            'status' => $validated['status']
        ]);

        // Optional: log notes in activity log if needed

        return redirect()->back()->with('success', 'Referral status updated successfully.');
    }

    /**
     * ✅ Download referral document
     */
    public function download(Referral $referral)
    {
        // Authorization
        $this->authorize('view', $referral);

        if (!$referral->document_path || !Storage::exists($referral->document_path)) {
            return redirect()->back()->with('error', 'Document not found.');
        }

        // Get file extension
        $extension = pathinfo($referral->document_path, PATHINFO_EXTENSION);

        // Descriptive download filename
        $downloadName = 'Referral_' . str_pad($referral->id, 6, '0', STR_PAD_LEFT) . '.' . $extension;

        // Set MIME types
        $mimeTypes = [
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'doc' => 'application/msword',
            'pdf' => 'application/pdf',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'xls' => 'application/vnd.ms-excel',
        ];

        $mimeType = $mimeTypes[strtolower($extension)] ?? 'application/octet-stream';

        return Storage::download($referral->document_path, $downloadName, [
            'Content-Type' => $mimeType,
        ]);
    }

    /**
     * Remove the specified referral
     */
    public function destroy(Referral $referral)
    {
        if ($referral->document_path) {
            Storage::disk('public')->delete($referral->document_path);
        }

        $referral->delete();

        return redirect()
            ->route('official.referrals.index')
            ->with('success', 'Referral deleted successfully.');
    }
}
