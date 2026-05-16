<?php
// File: app/Exports/AnalyticsExport.php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class AnalyticsExport implements WithMultipleSheets
{
    protected $stats;
    protected $recentActivities;

    public function __construct($stats, $recentActivities)
    {
        $this->stats = $stats;
        $this->recentActivities = $recentActivities;
    }

    public function sheets(): array
    {
        $sheets = [
            new AnalyticsSummarySheet($this->stats),
            new RecentActivitySheet($this->recentActivities),
        ];

        return $sheets;
    }
}

class AnalyticsSummarySheet implements FromCollection, WithHeadings, WithTitle
{
    protected $stats;

    public function __construct($stats)
    {
        $this->stats = $stats;
    }

    public function collection()
    {
        return collect([
            [
                'Metric' => 'Total Users',
                'Value' => $this->stats['total_users'],
                'This Month' => $this->stats['total_users_month']
            ],
            [
                'Metric' => 'Total Cases',
                'Value' => $this->stats['total_incidents'],
                'This Month' => $this->stats['total_incidents_month']
            ],
            [
                'Metric' => 'Resolved Cases',
                'Value' => $this->stats['resolved_incidents'],
                'This Month' => 'N/A'
            ],
            [
                'Metric' => 'Resolution Rate',
                'Value' => $this->stats['resolution_rate'] . '%',
                'This Month' => 'N/A'
            ],
            [
                'Metric' => 'Pending Cases',
                'Value' => $this->stats['pending_incidents'],
                'This Month' => 'N/A'
            ],
            [
                'Metric' => 'Active BPOs',
                'Value' => $this->stats['active_bpos'],
                'This Month' => $this->stats['bpo_issuance_rate']
            ],
        ]);
    }

    public function headings(): array
    {
        return ['Metric', 'Total Value', 'This Month'];
    }

    public function title(): string
    {
        return 'Summary';
    }
}

class RecentActivitySheet implements FromCollection, WithHeadings, WithTitle
{
    protected $recentActivities;

    public function __construct($recentActivities)
    {
        $this->recentActivities = $recentActivities;
    }

    public function collection()
    {
        return $this->recentActivities->map(function ($activity) {
            return [
                'Date' => $activity->created_at->format('Y-m-d H:i'),
                'Activity' => $activity->action,
                'User' => $activity->user->full_name ?? 'System',
                'Details' => $activity->description,
            ];
        });
    }

    public function headings(): array
    {
        return ['Date', 'Activity', 'User', 'Details'];
    }

    public function title(): string
    {
        return 'Recent Activity';
    }
}