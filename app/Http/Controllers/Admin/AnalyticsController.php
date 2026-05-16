<?php
// File: app/Http/Controllers/Admin/AnalyticsController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Models\User;
use App\Models\ActivityLog;
use App\Models\Bpo;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AnalyticsExport;
use Barryvdh\DomPDF\Facade\Pdf;

class AnalyticsController extends Controller
{
    /**
     * Display analytics dashboard
     */
    public function index()
    {
        try {
            // Date Ranges
            $now = Carbon::now();
            $startOfMonth = $now->copy()->startOfMonth();

            // User Statistics
            $totalUsers = User::count();
            $newUsersThisMonth = User::where('created_at', '>=', $startOfMonth)->count();
            $residentCount = User::where('role', 'resident')->count();
            $officialCount = User::where('role', 'barangay_official')->count();
            $adminCount = User::where('role', 'admin')->count();

            // Incident Statistics
            $totalIncidents = Incident::count();
            $incidentsThisMonth = Incident::where('created_at', '>=', $startOfMonth)->count();
            $resolvedIncidents = Incident::where('status', 'resolved')->count();
            $pendingCount = Incident::where('status', 'pending')->count();
            $inReviewCount = Incident::where('status', 'in_review')->count();
            $referredCount = Incident::where('status', 'referred')->count();

            $resolutionRate = $totalIncidents > 0 
                ? round(($resolvedIncidents / $totalIncidents) * 100, 1) 
                : 0;

            // BPO Statistics
            $activeBpos = Bpo::where('status', 'active')->count();
            $bposThisMonth = Bpo::where('created_at', '>=', $startOfMonth)->count();

            // Monthly Trends (12 months)
            $monthlyLabels = [];
            $monthlyCounts = [];
            for ($i = 11; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i);
                $monthlyLabels[] = $date->format('M Y');
                $monthlyCounts[] = Incident::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count();
            }

            // Case Type Analysis
            $caseTypes = Incident::select('incident_type', DB::raw('COUNT(*) as count'))
                ->groupBy('incident_type')
                ->orderBy('count', 'desc')
                ->get();

            $caseTypeLabels = $caseTypes->pluck('incident_type')->toArray();
            $caseTypeCounts = $caseTypes->pluck('count')->toArray();

            if (empty($caseTypeLabels)) {
                $caseTypeLabels = ['Physical', 'Sexual', 'Psychological', 'Economic', 'Child'];
                $caseTypeCounts = [0, 0, 0, 0, 0];
            }

            // Recent Activities
            $recentActivities = ActivityLog::with('user')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            return view('admin.analytics.index', compact(
                'totalUsers',
                'newUsersThisMonth',
                'residentCount',
                'officialCount',
                'adminCount',
                'totalIncidents',
                'incidentsThisMonth',
                'resolvedIncidents',
                'resolutionRate',
                'pendingCount',
                'inReviewCount',
                'referredCount',
                'activeBpos',
                'bposThisMonth',
                'monthlyLabels',
                'monthlyCounts',
                'caseTypeLabels',
                'caseTypeCounts',
                'recentActivities'
            ));
        } catch (\Exception $e) {
            \Log::error('Analytics Error: ' . $e->getMessage());
            return view('admin.reports.index', [
                'recentActivities' => collect()
            ]);
        }
    }

    /**
     * Export analytics report (PDF or Excel)
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $stats = $this->getDashboardStats();
        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(20)
            ->get();

        // Monthly Trends (12 months)
        $monthlyLabels = [];
        $monthlyCounts = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthlyLabels[] = $date->format('M Y');
            $monthlyCounts[] = Incident::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        // Case Type Analysis
        $caseTypes = Incident::select('incident_type', DB::raw('COUNT(*) as count'))
            ->groupBy('incident_type')
            ->orderBy('count', 'desc')
            ->get();
        $caseTypeLabels = $caseTypes->pluck('incident_type')->toArray();
        $caseTypeCounts = $caseTypes->pluck('count')->toArray();

        $fileName = 'vawc-analytics-report-' . date('Y-m-d') . '.' . ($format === 'excel' ? 'xlsx' : 'pdf');

        if ($format === 'excel') {
            return Excel::download(new AnalyticsExport($stats, $recentActivities), $fileName);
        }

        $pdf = Pdf::loadView(
            'admin.exports.analytics-pdf',
            compact(
                'stats',
                'recentActivities',
                'monthlyLabels',
                'monthlyCounts',
                'caseTypeLabels',
                'caseTypeCounts'
            )
        );
        return $pdf->download($fileName);
    }

    /**
     * Helper: Get dashboard statistics
     */
    private function getDashboardStats()
    {
        $totalUsers = User::count();
        $totalUsersMonth = User::where('created_at', '>=', now()->subMonth())->count();
        
        $totalIncidents = Incident::count();
        $totalIncidentsMonth = Incident::where('created_at', '>=', now()->subMonth())->count();
        
        $resolvedIncidents = Incident::where('status', 'resolved')->count();
        $pendingIncidents = Incident::where('status', 'pending')->count();
        $inProgressIncidents = Incident::where('status', 'in_review')->count();
        $referredIncidents = Incident::where('status', 'referred')->count();
        
        $resolutionRate = $totalIncidents > 0 ? round(($resolvedIncidents / $totalIncidents) * 100) : 0;
        
        $activeBpos = Bpo::where('status', 'active')->count();
        $bpoIssuanceRate = Bpo::where('created_at', '>=', now()->subMonth())->count();

        return [
            'total_users' => $totalUsers,
            'total_users_month' => $totalUsersMonth,
            'total_incidents' => $totalIncidents,
            'total_incidents_month' => $totalIncidentsMonth,
            'resolved_incidents' => $resolvedIncidents,
            'pending_incidents' => $pendingIncidents,
            'in_progress_incidents' => $inProgressIncidents,
            'referred_incidents' => $referredIncidents,
            'resolution_rate' => $resolutionRate,
            'active_bpos' => $activeBpos,
            'bpo_issuance_rate' => $bpoIssuanceRate,
        ];
    }
}
