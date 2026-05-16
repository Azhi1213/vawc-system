<?php
// File: app/Notifications/BPOIssued.php

namespace App\Notifications;

use App\Models\BPO;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BPOIssued extends Notification implements ShouldQueue
{
    use Queueable;

    protected $bpo;

    public function __construct(BPO $bpo)
    {
        $this->bpo = $bpo;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Barangay Protection Order Issued - VAWC System')
            ->greeting('Dear ' . $notifiable->first_name . ',')
            ->line('A Barangay Protection Order (BPO) has been issued for your case.')
            ->line('**BPO Details:**')
            ->line('- BPO Number: ' . $this->bpo->bpo_number)
            ->line('- Effective Date: ' . $this->bpo->effective_date->format('F d, Y'))
            ->line('- Expiry Date: ' . $this->bpo->expiry_date->format('F d, Y'))
            ->line('- Issued by: ' . $this->bpo->issuedBy->full_name)
            ->line('**Protection Orders:**')
            ->line($this->bpo->protection_orders)
            ->when($this->bpo->conditions, function ($mail) {
                return $mail->line('**Additional Conditions:**')
                           ->line($this->bpo->conditions);
            })
            ->line('**Important Information:**')
            ->line('- This BPO is legally binding and enforceable')
            ->line('- Any violation should be reported immediately to authorities')
            ->line('- Keep a copy of this BPO with you at all times')
            ->line('- Contact law enforcement (911) if the BPO is violated')
            ->action('Download BPO Document', url('/official/bpo/' . $this->bpo->id . '/download'))
            ->line('Your safety is our priority. Please follow all safety measures and contact us if you need assistance.')
            ->line('**Emergency Contacts:** 911 | Hotline: 8888 | Text: 2366')
            ->salutation('Stay safe, VAWC Protection Team');
    }

    public function toDatabase($notifiable)
    {
        return [
            'bpo_id' => $this->bpo->id,
            'incident_id' => $this->bpo->incident_id,
            'title' => 'Barangay Protection Order Issued',
            'message' => 'BPO #' . $this->bpo->bpo_number . ' has been issued for your protection. Please review the terms and conditions.',
            'type' => 'success',
            'action_url' => '/official/bpo/' . $this->bpo->id,
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'bpo_id' => $this->bpo->id,
            'bpo_number' => $this->bpo->bpo_number,
            'incident_id' => $this->bpo->incident_id,
            'effective_date' => $this->bpo->effective_date,
            'expiry_date' => $this->bpo->expiry_date,
        ];
    }
}