<?php
// File: app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\BPO;
use App\Models\Notification;
use App\Models\User;
use App\Services\NotificationService;

class DashboardController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function userDashboard()
    {
        // Ensure only residents can access this dashboard
        if (!auth()->user()->isResident()) {
            abort(403, 'Unauthorized access. Resident privileges required.');
        }

        $user = auth()->user();
        $incidents = $user->incidents()->latest()->take(5)->get();
        $notifications = $user->notifications()->where('is_read', false)->latest()->take(5)->get();

        $stats = [
            'total_reports' => $user->incidents()->count(),
            'pending_reports' => $user->incidents()->where('status', 'pending')->count(),
            'resolved_reports' => $user->incidents()->where('status', 'resolved')->count(),
            'unread_notifications' => $user->notifications()->where('is_read', false)->count(),
        ];

        return view('user.dashboard', compact('user', 'incidents', 'notifications', 'stats'));
    }

    public function officialDashboard()
    {
        try {
            // Calculate statistics
            $stats = [
                'total_incidents' => Incident::count(),
                'pending_incidents' => Incident::where('status', 'pending')->count(),
                'in_review_incidents' => Incident::where('status', 'in_review')->count(),
                'resolved_incidents' => Incident::where('status', 'resolved')->count(),
                'referred_incidents' => Incident::where('status', 'referred')->count(),
                'active_bpos' => BPO::where('status', 'active')->count(),
            ];

            // Get recent incidents with user data
            $incidents = Incident::with(['user' => function($query) {
                $query->select('id', 'first_name', 'last_name', 'email');
            }])
                ->latest()
                ->take(10)
                ->get();

            // Get recent notifications using the service
            $notifications = $this->notificationService->getUserNotifications(auth()->user(), 5);

        } catch (\Exception $e) {
            // Fallback data if there's an error
            $stats = [
                'total_incidents' => 0,
                'pending_incidents' => 0,
                'in_review_incidents' => 0,
                'resolved_incidents' => 0,
                'referred_incidents' => 0,
                'active_bpos' => 0,
            ];

            $incidents = collect([]);
            $notifications = collect([]);

            \Log::error('DashboardController error: ' . $e->getMessage());
        }

        return view('official.dashboard', compact('incidents', 'notifications', 'stats'));
    }

    public function adminDashboard()
    {
        $recentIncidents = Incident::with(['user'])->latest()->take(10)->get();
        $recentUsers = User::latest()->take(10)->get();

        $stats = [
            'total_users' => User::count(),
            'total_residents' => User::where('role', 'resident')->count(),
            'total_officials' => User::where('role', 'barangay_official')->count(),
            'total_incidents' => Incident::count(),
            'pending_incidents' => Incident::where('status', 'pending')->count(),
            'resolved_incidents' => Incident::where('status', 'resolved')->count(),
            'active_bpos' => BPO::where('status', 'active')->count(),
        ];

        return view('admin.dashboard', compact('recentIncidents', 'recentUsers', 'stats'));
    }
}
