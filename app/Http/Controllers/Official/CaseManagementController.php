<?php
// app/Http/Controllers/Official/CaseManagementController.php

namespace App\Http\Controllers\Official;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class CaseManagementController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Process a new case (auto-triggered when case is created)
     */
    public function processCase($caseId)
    {
        $incident = Incident::with('user')->findOrFail($caseId);
        
        // Auto-assign to reviewing official
        $incident->update([
            'status' => 'under_review',
            'assigned_to' => auth()->id(),
        ]);

        // Notify reporter that case is being reviewed
        $this->notificationService->sendNotification(
            $incident->user,
            'case_under_review',
            'Case Under Review - VAWC System',
            "Your case is now under review by our team. We will contact you within 24 hours.",
            [
                'case_id' => $incident->id,
                'assigned_officer' => auth()->user()->name,
                'action_url' => route('incidents.show', $incident->id)
            ]
        );

        return redirect()->back()->with('success', 'Case assigned for review.');
    }

    /**
     * Refer case to external agency
     */
    public function referToAgency(Request $request, $caseId)
    {
        $request->validate([
            'agency' => 'required|string',
            'reason' => 'required|string',
        ]);

        $incident = Incident::with('user')->findOrFail($caseId);
        $oldStatus = $incident->status;

        $incident->update([
            'status' => 'referred',
            'referred_to' => $request->agency,
            'referral_reason' => $request->reason,
            'referred_at' => now(),
        ]);

        // Notify reporter about referral
        $this->notificationService->notifyCaseReferred(
            $incident->user,
            $incident->id,
            $request->agency
        );

        // Also notify about status change
        $this->notificationService->notifyCaseStatusUpdate(
            $incident->user,
            $incident->id,
            $oldStatus,
            'referred'
        );

        return redirect()->back()->with('success', "Case referred to {$request->agency}.");
    }

    /**
     * Escalate case to higher authority
     */
    public function escalateCase(Request $request, $caseId)
    {
        $incident = Incident::with('user')->findOrFail($caseId);
        $oldStatus = $incident->status;

        $incident->update([
            'status' => 'escalated',
            'escalated_to' => $request->authority,
            'escalation_reason' => $request->reason,
        ]);

        // Notify about escalation
        $this->notificationService->sendNotification(
            $incident->user,
            'case_escalated',
            'Case Escalated - VAWC System',
            "Your case has been escalated to {$request->authority} for further action.",
            [
                'case_id' => $incident->id,
                'authority' => $request->authority,
                'reason' => $request->reason,
                'action_url' => route('incidents.show', $incident->id)
            ]
        );

        // Status update notification
        $this->notificationService->notifyCaseStatusUpdate(
            $incident->user,
            $incident->id,
            $oldStatus,
            'escalated'
        );

        return redirect()->back()->with('success', "Case escalated to {$request->authority}.");
    }

    /**
     * Resolve a case
     */
    public function resolveCase(Request $request, $caseId)
    {
        $incident = Incident::with('user')->findOrFail($caseId);
        $oldStatus = $incident->status;

        $incident->update([
            'status' => 'resolved',
            'resolution' => $request->resolution,
            'resolved_at' => now(),
        ]);

        // Final status update notification
        $this->notificationService->notifyCaseStatusUpdate(
            $incident->user,
            $incident->id,
            $oldStatus,
            'resolved'
        );

        // Additional resolution notification
        $this->notificationService->sendNotification(
            $incident->user,
            'case_resolved',
            'Case Resolved - VAWC System',
            "Your case has been successfully resolved. Resolution: {$request->resolution}",
            [
                'case_id' => $incident->id,
                'resolution' => $request->resolution,
                'action_url' => route('incidents.show', $incident->id)
            ]
        );

        return redirect()->back()->with('success', 'Case marked as resolved.');
    }
}