<?php
// File: app/Mail/IncidentReportReceived.php

namespace App\Mail;

use App\Models\Incident;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class IncidentReportReceived extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $incident;

    public function __construct(Incident $incident)
    {
        $this->incident = $incident;
    }

    public function build()
    {
        return $this->view('emails.incident-received')
                    ->subject('Incident Report Received - VAWC System')
                    ->with([
                        'incident' => $this->incident,
                        'reporterName' => $this->incident->user->full_name,
                        'caseNumber' => str_pad($this->incident->id, 6, '0', STR_PAD_LEFT),
                    ]);
    }
}