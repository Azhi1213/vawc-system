<?php
// app/Services/NotificationService.php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\CaseNotification;

class NotificationService
{
    /**
     * Send notification to user
     */
    public function sendNotification(User $user, string $type, string $title, string $message, array $data = [])
    {
        try {
            // FIXED: Use Notification::create() instead of createForUser()
            $notification = Notification::create([
                'user_id' => $user->id,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'data' => $data,
                'is_read' => false,
            ]);

            // Send email notification
            $this->sendEmailNotification($user, $title, $message, $data);

            // You can add other notification channels here (SMS, push, etc.)
            return $notification;

        } catch (\Exception $e) {
            \Log::error('Notification sending failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send email notification
     */
    private function sendEmailNotification(User $user, string $title, string $message, array $data = [])
    {
        try {
            Mail::to($user->email)->send(new CaseNotification($user, $title, $message, $data));
            return true;
        } catch (\Exception $e) {
            \Log::error('Email notification failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Notify user about case received
     */
    public function notifyCaseReceived(User $user, $caseId, $caseType)
    {
        $title = "Case Received - VAWC System";
        $message = "Your {$caseType} case has been successfully received and is under review. Case ID: {$caseId}";
        
        return $this->sendNotification($user, 'case_received', $title, $message, [
            'case_id' => $caseId,
            'case_type' => $caseType,
            'action_url' => route('incidents.show', $caseId)
        ]);
    }

    /**
     * Notify user about case referral
     */
    public function notifyCaseReferred(User $user, $caseId, $referralAgency)
    {
        $title = "Case Referred - VAWC System";
        $message = "Your case has been referred to {$referralAgency} for further action.";
        
        return $this->sendNotification($user, 'case_referred', $title, $message, [
            'case_id' => $caseId,
            'referral_agency' => $referralAgency,
            'action_url' => route('incidents.show', $caseId)
        ]);
    }

    /**
     * Notify about BPO issuance
     */
    public function notifyBpoIssued(User $user, $caseId, $bpoDetails)
    {
        $title = "BPO Issued - VAWC System";
        $message = "A Barangay Protection Order has been issued for your case.";
        
        return $this->sendNotification($user, 'bpo_issued', $title, $message, [
            'case_id' => $caseId,
            'bpo_details' => $bpoDetails,
            'action_url' => route('bpo.show', $bpoDetails['id'])
        ]);
    }

    /**
     * Notify about case status update
     */
    public function notifyCaseStatusUpdate(User $user, $caseId, $oldStatus, $newStatus)
    {
        $title = "Case Status Updated - VAWC System";
        $message = "Your case status has been updated from " . ucfirst($oldStatus) . " to " . ucfirst($newStatus) . ".";
        
        return $this->sendNotification($user, 'status_updated', $title, $message, [
            'case_id' => $caseId,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'action_url' => route('incidents.show', $caseId)
        ]);
    }

    /**
     * Get user notifications
     */
    public function getUserNotifications(User $user, $limit = 10)
    {
        return Notification::where('user_id', $user->id)
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Mark notifications as read
     */
    public function markAsRead($notificationIds)
    {
        return Notification::whereIn('id', (array)$notificationIds)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);
    }
}
