<?php
// app/Http/Controllers/Official/OfficialController.php

namespace App\Http\Controllers\Official;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class OfficialController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function referCase(Request $request, $caseId)
    {
        $incident = Incident::findOrFail($caseId);
        $agency = $request->input('agency');

        // Update case status and referral information
        $incident->update([
            'status' => 'referred',
            'referred_to' => $agency,
            'referred_by' => auth()->id(),
            'referred_at' => now(),
        ]);

        // Send referral notification to the case reporter
        $this->notificationService->notifyCaseReferred(
            $incident->user, 
            $incident->id, 
            $agency
        );

        return redirect()->back()
            ->with('success', "Case referred to {$agency}. Notification sent to reporter.");
    }

    public function updateCaseStatus(Request $request, $caseId)
    {
        $incident = Incident::findOrFail($caseId);
        $oldStatus = $incident->status;
        $newStatus = $request->input('status');

        $incident->update(['status' => $newStatus]);

        // Send status update notification
        $this->notificationService->notifyCaseStatusUpdate(
            $incident->user,
            $incident->id,
            $oldStatus,
            $newStatus
        );

        return redirect()->back()
            ->with('success', "Case status updated from {$oldStatus} to {$newStatus}.");
    }
}