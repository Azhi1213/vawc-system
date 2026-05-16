<?php
// File: app/Models/ActivityLog.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'changes',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'changes' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function logActivity($action, $model = null, $changes = null)
    {
        // Determine the user responsible for the action
        $userId = auth()->id();
        if (!$userId && $model instanceof User) {
            $userId = $model->id; // e.g., during registration before login
        }
        // Ensure FK integrity (set to null if the user does not actually exist)
        if ($userId && !User::whereKey($userId)->exists()) {
            $userId = null;
        }

        $log = new self([
            'user_id' => $userId,
            'action' => $action,
            'changes' => $changes,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        if ($model) {
            $log->model_type = get_class($model);
            $log->model_id = $model->id;
        }

        $log->save();
        return $log;
    }
}