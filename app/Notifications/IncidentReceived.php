<?php
// File: app/Notifications/IncidentReceived.php

namespace App\Notifications;

use App\Models\Incident;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class IncidentReceived extends Notification implements ShouldQueue
{
    use Queueable;

    protected $incident;

    public function __construct(Incident $incident)
    {
        $this->incident = $incident;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Incident Report Received - VAWC System')
            ->greeting('Dear ' . $notifiable->first_name . ',')
            ->line('We have received your incident report and want to assure you that it is being taken seriously.')
            ->line('**Report Details:**')
            ->line('- Type: ' . $this->incident->incident_type)
            ->line('- Date Reported: ' . $this->incident->created_at->format('F d, Y h:i A'))
            ->line('- Location: ' . $this->incident->location)
            ->line('Your case is now being reviewed by our team. You will be notified of any updates.')
            ->line('**Important:**')
            ->line('- Keep this email for your records')
            ->line('- You can track your case status by logging into the system')
            ->line('- If you are in immediate danger, please call 911 or our emergency hotline: 8888')
            ->action('View Your Report', url('/incidents/' . $this->incident->id))
            ->line('Thank you for trusting us with your report. Your safety and well-being are our priority.')
            ->salutation('Sincerely, VAWC Support Team');
    }

    public function toDatabase($notifiable)
    {
        return [
            'incident_id' => $this->incident->id,
            'title' => 'Incident Report Received',
            'message' => 'Your ' . strtolower($this->incident->incident_type) . ' report has been successfully submitted and is being reviewed.',
            'type' => 'success',
            'action_url' => '/incidents/' . $this->incident->id,
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'incident_id' => $this->incident->id,
            'incident_type' => $this->incident->incident_type,
            'created_at' => $this->incident->created_at,
        ];
    }
}