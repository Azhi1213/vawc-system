<!-- File: resources/views/official/dashboard.blade.php -->
@extends('layouts.app')

@php
    use Carbon\Carbon;
@endphp

@section('title', 'Official Dashboard - VAWC System')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2"><i class="fas fa-tachometer-alt me-2"></i>Official Dashboard</h1>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body text-white">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Cases</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $stats['total_incidents'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-alt fa-2x opacity-75"></i>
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Pending</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $stats['pending_incidents'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x opacity-75"></i>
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">In Review</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $stats['in_review_incidents'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-search fa-2x opacity-75"></i>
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
    <!-- Recent Cases -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-list me-2"></i>Recent Cases
                    </h6>
                    <a href="{{ route('incidents.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-eye me-1"></i>View All
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($incidents->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Reporter</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($incidents as $incident)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar bg-primary text-white me-2">
                                                    {{ substr($incident->user->first_name, 0, 1) }}{{ substr($incident->user->last_name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <div class="fw-bold">{{ $incident->user->full_name }}</div>
                                                    <small class="text-muted">{{ $incident->user->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-bold">{{ $incident->incident_type }}</span><br>
                                            <small class="text-muted">{{ Str::limit($incident->location, 30) }}</small>
                                        </td>
                                        <td>
                                            <div>{{ \Carbon\Carbon::parse($incident->incident_date)->format('M d, Y') }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $incident->status_color }} rounded-pill">
                                                {{ ucfirst(str_replace('_', ' ', $incident->status)) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('incidents.show', $incident) }}" 
                                                   class="btn btn-outline-primary" 
                                                   title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if($incident->status !== 'resolved')
                                                    <button type="button" 
                                                            class="btn btn-outline-success" 
                                                            onclick="quickStatusUpdate({{ $incident->id }})"
                                                            title="Quick Update">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No recent cases</h5>
                        <p class="text-muted">New incident reports will appear here</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Notifications & Quick Actions -->
    <div class="col-lg-4">
        <!-- Recent Notifications -->
        <div class="card shadow mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-bell me-2"></i>Recent Notifications
                </h6>
            </div>
            <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                @if($notifications->count() > 0)
                    @foreach($notifications as $notification)
                        <div class="d-flex align-items-start mb-3 p-2 rounded {{ $notification->is_read ? 'bg-light' : 'bg-warning bg-opacity-10' }}">
                            <div class="flex-shrink-0 me-2">
                                @if($notification->type === 'success')
                                    <i class="fas fa-check-circle text-success"></i>
                                @elseif($notification->type === 'warning')
                                    <i class="fas fa-exclamation-triangle text-warning"></i>
                                @elseif($notification->type === 'error')
                                    <i class="fas fa-times-circle text-danger"></i>
                                @else
                                    <i class="fas fa-info-circle text-info"></i>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">{{ $notification->title }}</h6>
                                <p class="mb-1 small">{{ $notification->message }}</p>
                                <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-bell-slash fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">No notifications</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card shadow">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-bolt me-2"></i>Quick Actions
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('incidents.index') }}" class="btn btn-primary">
                        <i class="fas fa-list me-1"></i>View All Cases
                    </a>
                    <a href="{{ route('official.bpo.index') }}" class="btn btn-outline-warning">
                        <i class="fas fa-gavel me-1"></i>Manage BPOs
                    </a>
                    <a href="{{ route('official.referrals.index') }}" class="btn btn-outline-info">
                        <i class="fas fa-share-square me-1"></i>View Referrals
                    </a>
                    <button type="button" class="btn btn-outline-success" onclick="exportData()">
                        <i class="fas fa-download me-1"></i>Export Reports
                    </button>
                </div>

                <hr class="my-3">

                <div class="text-center">
                    <h6 class="text-danger fw-bold mb-2">Emergency Contacts</h6>
                    <p class="small mb-1">
                        <strong>Emergency:</strong> 911
                    </p>
                    <p class="small mb-1">
                        <strong>DSWD:</strong> (02) 8931-8101
                    </p>
                    <p class="small mb-0">
                        <strong>PNP Women & Children:</strong> 8722-0650
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function quickStatusUpdate(incidentId) {
        // Implementation for quick status update
        alert('Quick status update for incident #' + incidentId);
    }

    function exportData() {
        // Implementation for data export
        alert('Export functionality');
    }

    // Real-time updates simulation
    setInterval(function() {
        // Check for new cases
        updateDashboardStats();
    }, 30000); // Every 30 seconds

    function updateDashboardStats() {
        // AJAX call to update dashboard statistics
        // This would be implemented with actual endpoints
        console.log('Checking for dashboard updates...');
    }
</script>
@endpush