<?php
// File: app/Http/Controllers/IncidentController.php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Incident;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\NotificationService;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\IncidentsExport;
use Barryvdh\DomPDF\Facade\Pdf;

class IncidentController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * ✅ User & official incident listing
     */
    public function index(Request $request)
    {
        $query = Incident::query();

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('incident_type', $request->type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('incident_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('incident_date', '<=', $request->date_to);
        }

        // Show all incidents for officials/admin, only user's incidents for residents
        if (auth()->user()->isBarangayOfficial() || auth()->user()->isAdmin()) {
            $incidents = $query->with(['user', 'assignedOfficer'])->latest()->paginate(10);
        } else {
            $incidents = $query->where('user_id', auth()->id())->latest()->paginate(10);
        }

        return view('incidents.index', compact('incidents'));
    }

    public function create()
    {
        return view('incidents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'incident_type' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'incident_date' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('incidents', 'public');
        }

        $incident = Incident::create([
            'user_id' => auth()->id(),
            'incident_type' => $validated['incident_type'],
            'description' => $validated['description'],
            'location' => $validated['location'],
            'incident_date' => $validated['incident_date'],
            'image_path' => $imagePath,
        ]);

        $this->notificationService->notifyCaseReceived(
            auth()->user(),
            $incident->id,
            $incident->incident_type
        );

        Notification::createForUser(
            auth()->id(),
            'Incident Report Submitted',
            'Your incident report has been successfully submitted and is being reviewed.',
            'success'
        );

        $officials = User::where('role', 'barangay_official')->get();
        foreach ($officials as $official) {
            Notification::createForUser(
                $official->id,
                'New Incident Report',
                'A new incident report has been submitted by ' . auth()->user()->full_name,
                'info'
            );
        }

        ActivityLog::logActivity('Incident report created', $incident);

        return redirect()->route('incidents.index')->with('success', 'Incident report submitted successfully.');
    }

    public function show(Incident $incident)
    {
        $this->authorizeIncident($incident);
        return view('incidents.show', compact('incident'));
    }

    public function edit(Incident $incident)
    {
        $this->authorize('update', $incident);
        return view('incidents.edit', compact('incident'));
    }

    public function update(Request $request, Incident $incident)
    {
        if ($request->has('update_type') && $request->update_type === 'status') {
            if (!auth()->user()->hasRole('official') && !auth()->user()->hasRole('admin')) {
                abort(403, 'Only officials can update incident status.');
            }

            $validated = $request->validate([
                'status' => 'required|in:pending,in_review,resolved,referred',
                'status_notes' => 'nullable|string|max:1000',
                'assigned_to' => 'nullable|exists:users,id'
            ]);

            $oldStatus = $incident->status;
            $incident->update($validated);

            if ($oldStatus !== $validated['status']) {
                $this->notificationService->notifyCaseStatusUpdate(
                    $incident->user,
                    $incident->id,
                    $oldStatus,
                    $validated['status']
                );
            }

            return redirect()->back()->with('success', 'Status updated successfully.');
        } else {
            if (auth()->id() !== $incident->user_id) {
                abort(403, 'You can only edit your own incidents.');
            }

            $validated = $request->validate([
                'incident_type' => 'required|string|max:255',
                'description' => 'required|string',
                'location' => 'required|string|max:255',
                'incident_date' => 'required|date',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            ]);

            if ($request->hasFile('image')) {
                if ($incident->image_path) {
                    Storage::disk('public')->delete($incident->image_path);
                }
                $validated['image_path'] = $request->file('image')->store('incidents', 'public');
            }

            $incident->update($validated);

            ActivityLog::logActivity('Incident report updated', $incident);

            return redirect()->route('incidents.show', $incident)
                ->with('success', 'Incident updated successfully.');
        }
    }

    /**
     * ✅ Status update method
     */
    public function updateStatus(Request $request, Incident $incident)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_review,resolved,referred',
            'status_notes' => 'nullable|string|max:1000',
            'assigned_to' => 'nullable|exists:users,id'
        ]);

        $incident->update([
            'status' => $validated['status'],
            'status_notes' => $validated['status_notes'],
            'assigned_to' => $validated['assigned_to'],
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Incident status has been updated successfully.');
    }

    public function destroy(Incident $incident)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Only administrators can delete incidents.');
        }

        if ($incident->image_path) {
            Storage::disk('public')->delete($incident->image_path);
        }

        ActivityLog::logActivity('Incident report deleted', $incident);
        $incident->delete();

        return redirect()->route('admin.incidents')->with('success', 'Incident deleted successfully.');
    }

    /**
     * ✅ Bulk actions for incidents
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,update_status',
            'incidents' => 'required|array',
            'incidents.*' => 'exists:incidents,id',
            'status' => 'required_if:action,update_status'
        ]);

        $incidentIds = $request->incidents;

        switch ($request->action) {
            case 'delete':
                Incident::whereIn('id', $incidentIds)->delete();
                return back()->with('success', 'Selected incidents deleted successfully.');
            case 'update_status':
                Incident::whereIn('id', $incidentIds)->update(['status' => $request->status]);
                return back()->with('success', 'Selected incidents status updated successfully.');
        }

        return back()->with('error', 'Invalid action.');
    }

    /**
     * ✅ Admin incident listing
     */
    public function adminIndex(Request $request)
    {
        $query = Incident::with(['user', 'assignedOfficer']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('incident_type', $request->type);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('incident_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('incident_date', '<=', $request->date_to);
        }
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        $incidents = $query->latest()->paginate(10);

        return view('admin.incidents.index', compact('incidents'));
    }

    public function bulkDestroy(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Only administrators can delete incidents.');
        }

        $incidentIds = $request->input('incident_ids', []);
        if (empty($incidentIds)) {
            return redirect()->back()->with('error', 'No incidents selected.');
        }

        Incident::whereIn('id', $incidentIds)->delete();

        return redirect()->route('admin.incidents')
            ->with('success', count($incidentIds) . ' incidents deleted successfully.');
    }

    private function authorizeIncident(Incident $incident)
    {
        if (!auth()->user()->isAdmin() && 
            !auth()->user()->isBarangayOfficial() && 
            $incident->user_id !== auth()->id()) {
            abort(403);
        }
    }

    /**
     * ✅ Export incidents (Excel or PDF)
     */
    public function export(Request $request)
    {
        // Authorization - only officials and admin can export
        if (!auth()->user()->isBarangayOfficial() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $format = $request->get('format', 'pdf'); // 'excel' or 'pdf'

        // Apply filters if any
        $query = Incident::with(['user', 'assignedOfficer']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('incident_type', $request->type);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('incident_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('incident_date', '<=', $request->date_to);
        }

        $incidents = $query->latest()->get();

        if ($format === 'excel') {
            return Excel::download(new IncidentsExport($incidents), 'incidents-' . date('Y-m-d') . '.xlsx');
        }

        // PDF Export
        $fileName = 'incidents-report-' . date('Y-m-d') . '.pdf';

        $pdf = Pdf::loadView('exports.incidents-pdf', compact('incidents'));
        
        return $pdf->download($fileName);
    }
}