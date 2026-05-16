<?php
// File: app/Http/Controllers/BPOController.php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BPO;
use App\Models\Incident;
use App\Models\Notification;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\NotificationService;

class BPOController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $bpos = BPO::with(['incident.user', 'issuedBy'])
                   ->orderBy('created_at', 'desc')
                   ->paginate(10);

        return view('official.bpo.index', compact('bpos'));
    }

    public function create(Request $request)
    {
        $incident = null;
        if ($request->has('incident_id')) {
            $incident = Incident::findOrFail($request->incident_id);
        }

        return view('official.bpo.create', compact('incident'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'incident_id' => 'required|exists:incidents,id',
            'respondent_name' => 'required|string|max:255',
            'respondent_address' => 'required|string',
            'petitioner_name' => 'required|string|max:255',
            'petitioner_address' => 'required|string',
            'protection_orders' => 'required|string',
            'effective_date' => 'required|date',
            'expiry_date' => 'required|date|after:effective_date',
            'conditions' => 'nullable|string',
        ]);

        // Create the BPO record
        $bpo = BPO::create([
            'bpo_number' => BPO::generateBPONumber(),
            'incident_id' => $validated['incident_id'],
            'issued_by' => auth()->id(),
            'respondent_name' => $validated['respondent_name'],
            'respondent_address' => $validated['respondent_address'],
            'petitioner_name' => $validated['petitioner_name'],
            'petitioner_address' => $validated['petitioner_address'],
            'protection_orders' => $validated['protection_orders'],
            'effective_date' => $validated['effective_date'],
            'expiry_date' => $validated['expiry_date'],
            'conditions' => $validated['conditions'],
        ]);

        // Update incident status
        $incident = Incident::find($validated['incident_id']);
        $incident->update(['status' => 'resolved']);

        // Send notification using NotificationService
        $this->notificationService->notifyBpoIssued(
            $incident->user,
            $incident->id,
            [
                'id' => $bpo->id,
                'valid_until' => $bpo->expiry_date,
                'issued_by' => auth()->user()->name,
            ]
        );

        // Create notification for the incident reporter
        Notification::createForUser(
            $incident->user_id,
            'Barangay Protection Order Issued',
            'A Barangay Protection Order (BPO #' . $bpo->bpo_number . ') has been issued for your case.',
            'success'
        );

        // Log the activity
        ActivityLog::logActivity('BPO created', $bpo);

        return redirect()->route('bpo.index')->with('success', 'Barangay Protection Order issued successfully.');
    }

    public function show(BPO $bpo)
    {
        return view('bpo.show', compact('bpo'));
    }

    public function download(BPO $bpo)
    {
        $pdf = Pdf::loadView('official.bpo.template', compact('bpo'));
        return $pdf->download('BPO-' . $bpo->bpo_number . '.pdf');
    }

    public function print(BPO $bpo)
    {
        return view('official.bpo.template', compact('bpo'));
    }

    public function updateStatus(Request $request, BPO $bpo)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,expired,revoked',
        ]);

        $oldStatus = $bpo->status;
        $bpo->update($validated);

        ActivityLog::logActivity('BPO status updated from ' . $oldStatus . ' to ' . $bpo->status, $bpo);

        return back()->with('success', 'BPO status updated successfully.');
    }
}
