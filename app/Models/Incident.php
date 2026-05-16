<?php
// File: app/Models/Incident.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasNotifications;
use Carbon\Carbon; // Import Carbon
use Illuminate\Support\Facades\Storage;

class Incident extends Model
{
    use HasFactory, HasNotifications;

    protected $fillable = [
        'user_id',
        'incident_type',
        'description',
        'location',
        'incident_date',
        'status',
        'assigned_to',
        'status_notes',
        'image_path',
        'evidence', // ✅ merged from your provided snippet
    ];

    // ensure created_at/updated_at are Carbon instances
    protected $casts = [
        'incident_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * ✅ Boot method to trigger notifications
     */
    protected static function boot()
    {
        parent::boot();

        // Notify user when incident is created
        static::created(function ($incident) {
            $incident->notifyUser(
                'case_received',
                'Case Received - VAWC System',
                "Your {$incident->incident_type} case has been successfully received and is under review. Case ID: {$incident->id}",
                [
                    'case_id' => $incident->id,
                    'case_type' => $incident->incident_type,
                    'action_url' => route('incidents.show', $incident->id),
                ]
            );
        });

        // Notify user when status changes
        static::updated(function ($incident) {
            if ($incident->isDirty('status')) {
                $oldStatus = $incident->getOriginal('status');
                $newStatus = $incident->status;

                $incident->notifyUser(
                    'status_updated',
                    'Case Status Updated - VAWC System',
                    "Your case status has been updated from " . ucfirst($oldStatus) . " to " . ucfirst($newStatus) . ".",
                    [
                        'case_id' => $incident->id,
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus,
                        'action_url' => route('incidents.show', $incident->id),
                    ]
                );
            }
        });
    }

    /**
     * ✅ Relationships
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Assigned official (from your snippet)
    public function assignedOfficer()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function bpo()
    {
        return $this->hasOne(BPO::class);
    }

    public function referrals()
    {
        return $this->hasMany(Referral::class);
    }

    /**
     * ✅ Accessor for status color (merged version)
     */
    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'pending' => 'warning',
            'in_review' => 'info',
            'resolved' => 'success',
            'referred' => 'primary', // ✅ kept from your provided version
            default => 'secondary',
        };
    }

    /**
     * ✅ Accessor for image URL
     */
    public function getImageUrlAttribute()
    {
        if (!$this->image_path) {
            return null;
        }

        $path = ltrim($this->image_path, '/');

        // If stored via Storage::disk('public')->put()/store(), use the public URL
        if (Storage::disk('public')->exists($path)) {
            return Storage::url($path);
        }

        // Fallback: attempt to build a public asset path
        return asset('storage/' . $path);
    }

    /**
     * Get the monthly incident counts for the past year
     *
     * @return array
     */
    public static function getMonthlyIncidentCounts()
    {
        $monthlyCounts = [];
        $monthlyLabels = [];

        for ($i = 11; $i >= 0; $i--) {
            // ensure a Carbon instance
            $date = Carbon::now()->subMonths($i);
            $monthlyLabels[] = $date->format('M Y');
            $monthlyCounts[] = Incident::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        return [
            'labels' => array_reverse($monthlyLabels),
            'counts' => array_reverse($monthlyCounts),
        ];
    }
}
