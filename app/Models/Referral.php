<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Referral extends Model
{
    use HasFactory;

    protected $fillable = [
        'incident_id',
        'referred_by',
        'agency_name',
        'agency_contact',
        'referral_reason',
        'summary',
        'document_path',
        'status',
        'agency_feedback',
        'notes',
        'referral_date',
    ];

    protected $casts = [
        'referral_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship: The incident associated with the referral
     */
    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    /**
     * Relationship: The user who made the referral
     */
    public function referredBy()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    /**
     * Accessor: Get a color for the status badge
     */
    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'pending' => 'warning',
            'accepted' => 'info',
            'completed' => 'success',
            'rejected' => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Accessor: Get formatted status
     */
    public function getFormattedStatusAttribute()
    {
        return ucfirst($this->status);
    }

    /**
     * Accessor: Get the document's public URL (if it exists)
     */
    public function getDocumentUrlAttribute()
    {
        if ($this->document_path && Storage::exists($this->document_path)) {
            return Storage::url($this->document_path);
            // OR to force download instead:
            // return route('official.referrals.download', $this);
        }
        return null;
    }
}
