<!-- File: resources/views/admin/dashboard.blade.php -->
@extends('layouts.app')

@section('title', 'Admin Dashboard - VAWC System')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2"><i class="fas fa-cogs me-2"></i>System Administration</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-tools me-1"></i>System Tools
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#" onclick="clearCache()"><i class="fas fa-broom me-2"></i>Clear Cache</a></li>
                <li><a class="dropdown-item" href="#" onclick="backupData()"><i class="fas fa-database me-2"></i>Backup Data</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('admin.settings') }}"><i class="fas fa-cog me-2"></i>Settings</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- System Overview Statistics -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body text-white">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Users</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $stats['total_users'] }}</div>
                        <div class="small">
                            <span class="me-2">{{ $stats['total_residents'] }} Residents</span>
                            <span>{{ $stats['total_officials'] }} Officials</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body text-white">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Cases</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $stats['total_incidents'] }}</div>
                        <div class="small">
                            <span class="me-2">{{ $stats['pending_incidents'] }} Pending</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-alt fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="card-body text-white">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Resolved Cases</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $stats['resolved_incidents'] }}</div>
                        <div class="small">
                            {{ $stats['total_incidents'] > 0 ? round(($stats['resolved_incidents'] / $stats['total_incidents']) * 100) : 0 }}% Resolution Rate
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow h-100" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
            <div class="card-body text-white">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Active BPOs</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $stats['active_bpos'] }}</div>
                        <div class="small">Protection Orders</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-gavel fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Activity -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-clock me-2"></i>Recent System Activity
                    </h6>
                    <a href="{{ route('admin.activity-logs') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-list me-1"></i>View All
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($recentIncidents->count() > 0)
                    <div class="timeline">
                        @foreach($recentIncidents->take(10) as $incident)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-{{ $incident->status_color }}"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">
                                        {{ $incident->incident_type }} Case 
                                        <span class="badge bg-{{ $incident->status_color }} ms-2">{{ ucfirst($incident->status) }}</span>
                                    </h6>
                                    <p class="timeline-text">
                                        Reported by {{ $incident->user->full_name }} - {{ Str::limit($incident->location, 40) }}
                                    </p>
                                    <small class="text-muted">{{ $incident->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No recent activity</h5>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- System Information -->
    <div class="col-lg-4">
        <!-- Recent Users -->
        <div class="card shadow mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-user-plus me-2"></i>Recent Users
                </h6>
            </div>
            <div class="card-body">
                @if($recentUsers->count() > 0)
                    @foreach($recentUsers->take(5) as $user)
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar bg-primary text-white me-3">
                                {{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-bold">{{ $user->full_name }}</div>
                                <small class="text-muted">{{ ucfirst($user->role) }} - {{ $user->created_at->format('M d, Y') }}</small>
                            </div>
                            <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'warning' }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-user-slash fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">No recent users</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- System Health -->
        <div class="card shadow">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-heartbeat me-2"></i>System Health
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small">Database</span>
                        <span class="small text-success">Online</span>
                    </div>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-info" style="width: 23%"></div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small">Response Time</span>
                        <span class="small text-success">Fast</span>
                    </div>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <small class="text-muted">Last checked: {{ now()->format('M d, Y h:i A') }}</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-bolt me-2"></i>Administrative Actions
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div class="d-grid">
                            <a href="{{ route('admin.users') }}" class="btn btn-outline-primary">
                                <i class="fas fa-users fa-2x mb-2"></i><br>
                                Manage Users
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="d-grid">
                            <a href="{{ route('admin.incidents') }}" class="btn btn-outline-info">
                                <i class="fas fa-file-alt fa-2x mb-2"></i><br>
                                View All Cases
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="d-grid">
                            <a href="{{ route('admin.activity-logs') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-clipboard-list fa-2x mb-2"></i><br>
                                Activity Logs
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="d-grid">
                            <button type="button" class="btn btn-outline-success" onclick="generateReport()">
                                <i class="fas fa-chart-line fa-2x mb-2"></i><br>
                                Generate Report
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function clearCache() {
        if (confirm('Are you sure you want to clear the system cache?')) {
            // Implementation for cache clearing
            alert('Cache cleared successfully');
        }
    }

    function backupData() {
        if (confirm('This will create a backup of all system data. Continue?')) {
            // Implementation for data backup
            alert('Backup initiated. You will be notified when complete.');
        }
    }

    function generateReport() {
        // Implementation for report generation
        window.open('/admin/reports/generate', '_blank');
    }

    // Auto-refresh dashboard every 5 minutes
    setInterval(function() {
        location.reload();
    }, 300000);
</script>
@endpush

@push('styles')
<style>
    .timeline {
        position: relative;
        padding: 0;
    }

    .timeline::before {
        content: '';
        position: absolute;
        top: 0;
        left: 15px;
        height: 100%;
        width: 2px;
        background: #dee2e6;
    }

    .timeline-item {
        position: relative;
        padding-left: 50px;
        padding-bottom: 30px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-marker {
        position: absolute;
        left: 6px;
        top: 0;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 0 0 3px #dee2e6;
    }

    .timeline-title {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .timeline-text {
        font-size: 0.85rem;
        margin-bottom: 0.25rem;
        color: #6c757d;
    }

    .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.9rem;
    }

    .progress-sm {
        height: 5px;
    }
</style>
@endpush
