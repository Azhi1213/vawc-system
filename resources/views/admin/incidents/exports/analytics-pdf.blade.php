<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>VAWC Analytics Report</title>
    <style>
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #4a154b; padding-bottom: 20px; }
        .header h1 { color: #4a154b; margin: 0; }
        .summary-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 30px; }
        .stat-card { background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #4a154b; }
        .stat-value { font-size: 24px; font-weight: bold; color: #4a154b; }
        .stat-label { font-size: 14px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #4a154b; color: white; }
        .footer { margin-top: 30px; text-align: center; color: #666; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>VAWC Analytics Report</h1>
        <p>Generated on: {{ date('F j, Y g:i A') }}</p>
    </div>

    <div class="summary-stats">
        <div class="stat-card">
            <div class="stat-value">{{ $stats['total_users'] }}</div>
            <div class="stat-label">Total Users</div>
            <small>+{{ $stats['total_users_month'] }} this month</small>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $stats['total_incidents'] }}</div>
            <div class="stat-label">Total Cases</div>
            <small>+{{ $stats['total_incidents_month'] }} this month</small>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $stats['resolved_incidents'] }}</div>
            <div class="stat-label">Resolved Cases</div>
            <small>{{ $stats['resolution_rate'] }}% success rate</small>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $stats['active_bpos'] }}</div>
            <div class="stat-label">Active BPOs</div>
            <small>{{ $stats['bpo_issuance_rate'] }} issued this month</small>
        </div>
    </div>

    <h3>Case Status Distribution</h3>
    <table>
        <thead>
            <tr>
                <th>Status</th>
                <th>Count</th>
                <th>Percentage</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalCases = $stats['total_incidents'];
                $statuses = [
                    'Pending' => $stats['pending_incidents'],
                    'In Review' => $stats['in_progress_incidents'],
                    'Resolved' => $stats['resolved_incidents'],
                    'Referred' => $stats['referred_incidents']
                ];
            @endphp
            @foreach($statuses as $status => $count)
            <tr>
                <td>{{ $status }}</td>
                <td>{{ $count }}</td>
                <td>{{ $totalCases > 0 ? round(($count / $totalCases) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h3 style="margin-top: 30px;">Recent System Activity</h3>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Activity</th>
                <th>User</th>
                <th>Details</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentActivities as $activity)
            <tr>
                <td>{{ $activity->created_at->format('M d, Y H:i') }}</td>
                <td>{{ $activity->action }}</td>
                <td>{{ $activity->user->full_name ?? 'System' }}</td>
                <td>{{ $activity->description }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Confidential Report - VAWC Management System</p>
        <p>Page 1 of 1</p>
    </div>
</body>
</html>