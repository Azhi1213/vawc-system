<?php
// File: app/Notifications/IncidentStatusUpdated.php

namespace App\Notifications;

use App\Models\Incident;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class IncidentStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    protected $incident;
    protected $oldStatus;

    public function __construct(Incident $incident, $oldStatus)
    {
        $this->incident = $incident;
        $this->oldStatus = $oldStatus;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $statusMessage = $this->getStatusMessage($this->incident->status);

        return (new MailMessage)
            ->subject('Case Status Updated - VAWC System')
            ->greeting('Dear ' . $notifiable->first_name . ',')
            ->line('We want to update you on the status of your incident report.')
            ->line('**Status Update:**')
            ->line('- Previous Status: ' . ucfirst(str_replace('_', ' ', $this->oldStatus)))
            ->line('- New Status: ' . ucfirst(str_replace('_', ' ', $this->incident->status)))
            ->line('- Updated on: ' . $this->incident->updated_at->format('F d, Y h:i A'))
            ->line($statusMessage)
            ->when($this->incident->status_notes, function ($mail) {
                return $mail->line('**Additional Notes:**')
                           ->line($this->incident->status_notes);
            })
            ->when($this->incident->assignedOfficer, function ($mail) {
                return $mail->line('**Assigned Officer:** ' . $this->incident->assignedOfficer->full_name);
            })
            ->action('View Your Case', url('/incidents/' . $this->incident->id))
            ->line('If you have any questions or concerns, please don\'t hesitate to contact us.')
            ->line('**Emergency Contacts:** 911 | Hotline: 8888 | Text: 2366')
            ->salutation('Best regards, VAWC Support Team');
    }

    public function toDatabase($notifiable)
    {
        return [
            'incident_id' => $this->incident->id,
            'title' => 'Case Status Updated',
            'message' => 'Your case status has been updated to: ' . ucfirst(str_replace('_', ' ', $this->incident->status)),
            'type' => $this->getNotificationType($this->incident->status),
            'action_url' => '/incidents/' . $this->incident->id,
        ];
    }

    private function getStatusMessage($status)
    {
        $messages = [
            'pending' => 'Your case is in the queue and will be reviewed shortly.',
            'in_review' => 'Your case is currently being investigated by our team. We may contact you for additional information.',
            'resolved' => 'Your case has been resolved. Follow-up support may be available if needed.',
            'referred' => 'Your case has been referred to appropriate agencies for specialized assistance.',
        ];

        return $messages[$status] ?? 'Your case status has been updated.';
    }

    private function getNotificationType($status)
    {
        $types = [
            'pending' => 'warning',
            'in_review' => 'info',
            'resolved' => 'success',
            'referred' => 'info',
        ];

        return $types[$status] ?? 'info';
    }
}