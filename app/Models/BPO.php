<?php
// File: app/Models/BPO.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BPO extends Model
{
    use HasFactory;

    protected $table = 'bpos'; // Your table name

    protected $fillable = [
        'name',
        'email',
        'phone',
        'bpo_number',
        'incident_id',
        'issued_by',
        'respondent_name',
        'respondent_address',
        'petitioner_name',
        'petitioner_address',
        'protection_orders',
        'effective_date',
        'expiry_date',
        'status',
        'conditions',
    ];

    protected $casts = [
        'effective_date' => 'date',
        'expiry_date' => 'date',
    ];

    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    public function issuedBy()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function isExpired()
    {
        return $this->expiry_date < now();
    }

    public static function generateBPONumber()
    {
        $year = now()->year;
        $lastBPO = self::whereYear('created_at', $year)
                      ->orderBy('id', 'desc')
                      ->first();

        $sequence = $lastBPO ? (int) substr($lastBPO->bpo_number, -4) + 1 : 1;

        return 'BPO-' . $year . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
