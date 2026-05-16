@extends('layouts.app')

@section('title', 'Analytics & Reports - Admin - VAWC System')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2"><i class="fas fa-chart-line me-2"></i>Analytics & Reports</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-1"></i>Print Report
            </button>
            <a href="{{ route('admin.analytics.export', ['format' => 'pdf']) }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-file-pdf me-1"></i>Export PDF
            </a>
        </div>
    </div>
</div>
<!-- Summary Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card metric-card">
            <div class="card-body">
                <div class="metric-value">{{ $stats['total_users'] }}</div>
                <div class="metric-label">Total Users</div>
                <small>+{{ $stats['total_users_month'] }} this month</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card metric-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body">
                <div class="metric-value">{{ $stats['total_incidents'] }}</div>
                <div class="metric-label">Total Cases</div>
                <small>+{{ $stats['total_incidents_month'] }} this month</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card metric-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="card-body">
                <div class="metric-value">{{ $stats['resolved_incidents'] }}</div>
                <div class="metric-label">Resolved Cases</div>
                <small>{{ $stats['resolution_rate'] }}% success rate</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card metric-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
            <div class="card-body">
                <div class="metric-value">{{ $stats['active_bpos'] }}</div>
                <div class="metric-label">Active BPOs</div>
                <small>{{ $stats['bpo_issuance_rate'] }} issued this month</small>
            </div>
        </div>
    </div>
</div>

<!-- Charts and Analytics -->
<div class="row">
    <!-- Case Status Distribution -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow h-100">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-chart-pie me-2"></i>Case Status Distribution
                </h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Case Trends -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow h-100">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-chart-line me-2"></i>Monthly Case Trends
                </h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="monthlyTrendsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Case Type Analysis -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow h-100">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-chart-bar me-2"></i>Case Type Analysis
                </h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="caseTypeChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- User Activity -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow h-100">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-users me-2"></i>User Activity Overview
                </h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="userActivityChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-list me-2"></i>Recent System Activity
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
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
                                <td>{{ Str::limit($activity->description, 50) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Case Status Distribution Chart
    const statusChart = new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'In Review', 'Resolved', 'Referred'],
            datasets: [{
                data: [
                    {{ $stats['pending_incidents'] }},
                    {{ $stats['in_progress_incidents'] }},
                    {{ $stats['resolved_incidents'] }},
                    {{ $stats['referred_incidents'] ?? 0 }}
                ],
                backgroundColor: ['#ffc107', '#17a2b8', '#28a745', '#6c757d'],
                borderWidth: 2
            }]
        },
        options: {
            ...chartConfigs,
            plugins: {
                ...chartConfigs.plugins,
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((context.parsed / total) * 100);
                            return `${context.label}: ${context.parsed} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });

    // Monthly Trends Chart
    const monthlyChart = new Chart(document.getElementById('monthlyTrendsChart'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Cases Reported',
                data: [12, 19, 15, 25, 22, 30, 28, 32, 35, 40, 38, 45],
                borderColor: '#007bff',
                tension: 0.3,
                fill: true,
                backgroundColor: 'rgba(0, 123, 255, 0.1)'
            }]
        },
        options: chartConfigs
    });

    // Case Type Analysis Chart
    const caseTypeChart = new Chart(document.getElementById('caseTypeChart'), {
        type: 'bar',
        data: {
            labels: ['Physical', 'Sexual', 'Psychological', 'Economic', 'Child'],
            datasets: [{
                label: 'Cases by Type',
                data: [45, 30, 25, 15, 20],
                backgroundColor: ['#dc3545', '#6f42c1', '#fd7e14', '#20c997', '#ffc107']
            }]
        },
        options: chartConfigs,
    });

    // User Activity Chart
    const userActivityChart = new Chart(document.getElementById('userActivityChart'), {
        type: 'bar',
        data: {
            labels: ['Residents', 'Officials', 'Admins'],
            datasets: [{
                label: 'Active Users',
                data: [120, 15, 3],
                backgroundColor: ['#4a154b', '#8e44ad', '#3498db']
            }]
        },
        options: chartConfigs
    });

    function exportDashboard() {
        const html = document.documentElement.outerHTML;
        const blob = new Blob([html], { type: 'text/html' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'vawc-report-{{ date("Y-m-d") }}.html';
        a.click();
        URL.revokeObjectURL(url);
    }
</script>
@endpush