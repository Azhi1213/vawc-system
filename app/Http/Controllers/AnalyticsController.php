<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Check if user is admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }
        
        try {
            // Get current date ranges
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
            $resolvedCount = Incident::where('status', 'resolved')->count();
            $referredCount = Incident::where('status', 'referred')->count();

            // Calculate resolution rate
            $resolutionRate = $totalIncidents > 0 
                ? round(($resolvedIncidents / $totalIncidents) * 100, 1) 
                : 0;

            // BPO Statistics (if you have BPO model)
            $activeBpos = 0;
            $bposThisMonth = 0;

            // Monthly Trends (Last 12 months)
            $monthlyLabels = [];
            $monthlyCounts = [];
            
            for ($i = 11; $i >= 0; $i--) {
                $date = $now->copy()->subMonths($i);
                $monthlyLabels[] = $date->format('M');
                
                $count = Incident::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count();
                    
                $monthlyCounts[] = $count;
            }

            // Case Type Analysis
            $caseTypes = Incident::select('incident_type', DB::raw('COUNT(*) as count'))
                ->groupBy('incident_type')
                ->orderBy('count', 'desc')
                ->get();

            $caseTypeLabels = $caseTypes->pluck('incident_type')->toArray();
            $caseTypeCounts = $caseTypes->pluck('count')->toArray();

            // If no case types, provide default empty arrays
            if (empty($caseTypeLabels)) {
                $caseTypeLabels = ['Physical Violence', 'Sexual Violence', 'Psychological Violence', 'Economic Abuse', 'Child Abuse'];
                $caseTypeCounts = [0, 0, 0, 0, 0];
            }

            // Recent Activities (empty collection for now)
            $recentActivities = collect();

            return view('admin.reports.index', compact(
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
                'resolvedCount',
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
            // Log the error
            \Log::error('Analytics Error: ' . $e->getMessage());
            
            // Return view with default values
            return view('admin.reports.index', [
                'totalUsers' => 0,
                'newUsersThisMonth' => 0,
                'residentCount' => 0,
                'officialCount' => 0,
                'adminCount' => 0,
                'totalIncidents' => 0,
                'incidentsThisMonth' => 0,
                'resolvedIncidents' => 0,
                'resolutionRate' => 0,
                'pendingCount' => 0,
                'inReviewCount' => 0,
                'resolvedCount' => 0,
                'referredCount' => 0,
                'activeBpos' => 0,
                'bposThisMonth' => 0,
                'monthlyLabels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'monthlyCounts' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                'caseTypeLabels' => ['Physical Violence', 'Sexual Violence', 'Psychological Violence', 'Economic Abuse', 'Child Abuse'],
                'caseTypeCounts' => [0, 0, 0, 0, 0],
                'recentActivities' => collect()
            ]);
        }
    }

    public function generateReport(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:users,incidents,activities,bpos,performance',
            'date_range' => 'required',
            'format' => 'required|in:html,pdf,csv,excel'
        ]);

        return back()->with('info', 'Report generation feature coming soon!');
    }
}