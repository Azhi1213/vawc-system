<?php
// File: app/Http/Controllers/AdminController.php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Incident;
use App\Models\BPO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index()
    {
        // Add stats data for the dashboard
        $stats = [
            'total_users' => User::count(),
            'total_residents' => User::where('role', 'resident')->count(),
            'total_officials' => User::where('role', 'barangay_official')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'active_users' => User::where('status', 'active')->count(),
            'inactive_users' => User::where('status', 'inactive')->count(),
            'total_incidents' => Incident::count(),
            'pending_incidents' => Incident::where('status', 'pending')->count(),
            'in_progress_incidents' => Incident::where('status', 'in_progress')->count(),
            'resolved_incidents' => Incident::where('status', 'resolved')->count(),
            'active_bpos' => BPO::where('status', 'active')->count(),
            'recent_activities' => ActivityLog::latest()->take(5)->get(),
            'today_incidents' => Incident::whereDate('created_at', today())->count(),
            'week_incidents' => Incident::where('created_at', '>=', now()->subWeek())->count()
        ];
        
        // Recent data for dashboard widgets
        $recentIncidents = Incident::with(['user', 'assignedOfficer'])
                                 ->latest()
                                 ->take(5)
                                 ->get();

        $recentActivities = ActivityLog::with('user')
                                     ->latest()
                                     ->take(5)
                                     ->get();

        $recentUsers = User::latest()
                         ->take(5)
                         ->get();

        return view('admin.dashboard', [
            'title' => 'Admin Dashboard',
            'stats' => $stats,
            'recentIncidents' => $recentIncidents,
            'recentActivities' => $recentActivities,
            'recentUsers' => $recentUsers
        ]);
    }

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'required|string',
            'role' => 'required|in:admin,barangay_official,resident',
            'status' => 'required|in:active,inactive',
        ]);

        $user->update($validated);

        ActivityLog::logActivity('User updated by admin', $user);

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Cannot delete your own account.');
        }

        ActivityLog::logActivity('User deleted by admin', $user);
        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }

    public function incidents()
    {
        $incidents = Incident::with(['user', 'assignedOfficer'])
                            ->orderBy('created_at', 'desc')
                            ->paginate(15);

        return view('admin.incidents.index', compact('incidents'));
    }

    public function activityLogs()
    {
        $logs = ActivityLog::with('user')
                          ->orderBy('created_at', 'desc')
                          ->paginate(20);

        // If you need stats in the activity logs view, define them here
        $stats = [
            'total_logs' => ActivityLog::count(),
            'today_logs' => ActivityLog::whereDate('created_at', today())->count(),
            'users_with_most_activity' => User::withCount('activityLogs')
                                            ->orderBy('activity_logs_count', 'desc')
                                            ->take(5)
                                            ->get()
        ];

        return view('admin.activity-logs.index', compact('logs', 'stats'));
    }

    // Updated System Settings Methods
    public function systemSettings()
    {
        // You might want to load settings from database or config file
        $settings = [
            'system_name' => config('app.name', 'VAWC Reporting System'),
            'admin_email' => 'admin@vawc.local',
            'items_per_page' => 15,
            'email_notifications' => true,
            'sms_notifications' => false,
            'notification_email' => 'notifications@vawc.local',
            'maintenance_mode' => false,
            'maintenance_message' => 'System is under maintenance. Please check back later.'
        ];

        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'system_name' => 'required|string|max:255',
            'admin_email' => 'required|email',
            'items_per_page' => 'required|integer|in:10,15,20,50',
            'email_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
            'notification_email' => 'required|email',
            'maintenance_mode' => 'boolean',
            'maintenance_message' => 'nullable|string|max:500'
        ]);

        // Here you would typically save these settings to database or config file
        // For now, we'll just return a success message
        
        ActivityLog::logActivity('System settings updated by admin');

        return back()->with('success', 'Settings updated successfully.');
    }

    // Report Generation Methods
    public function reports()
    {
        $stats = [
            'total_users' => User::count(),
            'total_users_month' => User::whereMonth('created_at', now()->month)->count(),
            'total_incidents' => Incident::count(),
            'total_incidents_month' => Incident::whereMonth('created_at', now()->month)->count(),
            'pending_incidents' => Incident::where('status', 'pending')->count(),
            'in_progress_incidents' => Incident::where('status', 'in_progress')->count(),
            'resolved_incidents' => Incident::where('status', 'resolved')->count(),
            'referred_incidents' => Incident::where('status', 'referred')->count(),
            'resolution_rate' => Incident::count() > 0 ? round((Incident::where('status', 'resolved')->count() / Incident::count()) * 100) : 0,
            'active_bpos' => BPO::where('status', 'active')->count(),
            'bpo_issuance_rate' => BPO::whereMonth('created_at', now()->month)->count(),
        ];

        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.reports.index', compact('stats', 'recentActivities'));
    }

    public function generateReport(Request $request)
    {
        $validated = $request->validate([
            'report_type' => 'required|in:users,incidents,activities,bpos',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'format' => 'required|in:html,pdf,csv'
        ]);

        $reportType = $validated['report_type'];
        $startDate = $validated['start_date'];
        $endDate = $validated['end_date'];
        $format = $validated['format'];

        // Generate report data based on type
        $reportData = $this->generateReportData($reportType, $startDate, $endDate);
        $title = ucfirst($reportType) . ' Report';

        if ($format === 'pdf') {
            return $this->generatePdfReport($reportData, $title, $startDate, $endDate);
        } elseif ($format === 'csv') {
            return $this->generateCsvReport($reportData, $title, $reportType);
        }

        // HTML format (default)
        return view('admin.reports.show', compact('reportData', 'title', 'startDate', 'endDate', 'reportType'));
    }

    private function generateReportData($type, $startDate = null, $endDate = null)
    {
        $query = null;

        switch ($type) {
            case 'users':
                $query = User::with('activityLogs');
                break;
            case 'incidents':
                $query = Incident::with(['user', 'assignedOfficer']);
                break;
            case 'activities':
                $query = ActivityLog::with('user');
                break;
            case 'bpos':
                if (class_exists('App\Models\BPO') && \Schema::hasTable('bpos')) {
                    $query = BPO::query();
                }
                break;
        }

        if ($query && $startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($query && $endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        return $query ? $query->get() : collect([]);
    }

    private function generatePdfReport($data, $title, $startDate, $endDate)
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.reports.pdf', [
            'data' => $data,
            'title' => $title,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);

        return $pdf->download(strtolower(str_replace(' ', '_', $title)) . '.pdf');
    }

    private function generateCsvReport($data, $title, $type)
    {
        $fileName = strtolower(str_replace(' ', '_', $title)) . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function() use ($data, $type) {
            $file = fopen('php://output', 'w');
            
            // Add headers based on report type
            switch ($type) {
                case 'users':
                    fputcsv($file, ['ID', 'Name', 'Email', 'Role', 'Status', 'Created At']);
                    foreach ($data as $item) {
                        fputcsv($file, [
                            $item->id,
                            $item->first_name . ' ' . $item->last_name,
                            $item->email,
                            $item->role,
                            $item->status,
                            $item->created_at
                        ]);
                    }
                    break;
                case 'incidents':
                    fputcsv($file, ['ID', 'Title', 'Type', 'Status', 'Reporter', 'Created At']);
                    foreach ($data as $item) {
                        fputcsv($file, [
                            $item->id,
                            $item->title,
                            $item->type,
                            $item->status,
                            $item->user ? $item->user->name : 'Unknown',
                            $item->created_at
                        ]);
                    }
                    break;
                // Add other cases for activities and bpos
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}