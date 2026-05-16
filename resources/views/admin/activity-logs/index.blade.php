@extends('layouts.app')

@section('title', 'Activity Logs - Admin Panel')

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center py-4">
        <div class="d-flex align-items-center">
            <div class="header-icon-container bg-gradient-primary rounded-circle p-3 me-3 shadow-sm">
                <i class="fas fa-history text-white fa-lg"></i>
            </div>
            <div>
                <h1 class="h3 mb-1 fw-bold text-dark">Activity Logs</h1>
                <p class="text-muted mb-0">Monitor system activities and user actions</p>
            </div>
        </div>
        <!-- Removed all buttons -->
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100" style="border-left: 4px solid #667eea !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-uppercase text-muted mb-2">Total Logs</h6>
                            <h3 class="mb-0 fw-bold" style="color: #667eea;">{{ $logs->total() }}</h3>
                            <small class="text-muted">All activities</small>
                        </div>
                        <div class="stat-icon-container rounded-circle" style="background-color: rgba(102, 126, 234, 0.1);">
                            <i class="fas fa-history" style="color: #667eea;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100" style="border-left: 4px solid #f093fb !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-uppercase text-muted mb-2">Today</h6>
                            <h3 class="mb-0 fw-bold" style="color: #f093fb;">{{ $todayCount ?? 0 }}</h3>
                            <small class="text-muted">Last 24 hours</small>
                        </div>
                        <div class="stat-icon-container rounded-circle" style="background-color: rgba(240, 147, 251, 0.1);">
                            <i class="fas fa-calendar-day" style="color: #f093fb;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100" style="border-left: 4px solid #4facfe !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-uppercase text-muted mb-2">This Week</h6>
                            <h3 class="mb-0 fw-bold" style="color: #4facfe;">{{ $weekCount ?? 0 }}</h3>
                            <small class="text-muted">Last 7 days</small>
                        </div>
                        <div class="stat-icon-container rounded-circle" style="background-color: rgba(79, 172, 254, 0.1);">
                            <i class="fas fa-calendar-week" style="color: #4facfe;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100" style="border-left: 4px solid #43e97b !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-uppercase text-muted mb-2">System Actions</h6>
                            <h3 class="mb-0 fw-bold" style="color: #43e97b;">{{ $systemCount ?? 0 }}</h3>
                            <small class="text-muted">Automated activities</small>
                        </div>
                        <div class="stat-icon-container rounded-circle" style="background-color: rgba(67, 233, 123, 0.1);">
                            <i class="fas fa-robot" style="color: #43e97b;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Activity Logs Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2 text-primary"></i>
                    Activity History
                    <span class="badge bg-primary ms-2">{{ $logs->count() }}</span>
                </h5>
                <div class="text-muted small">
                    Showing {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of {{ $logs->total() }} records
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            @if($logs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Description</th>
                                <th>IP Address</th>
                                <th class="text-end pe-4">Timestamp</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $log)
                                <tr class="activity-row">
                                    <td class="ps-4">
                                        <span class="text-muted small">#{{ $log->id }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar bg-{{ $log->user ? 'primary' : 'secondary' }} text-white me-3">
                                                @if($log->user)
                                                    {{ substr($log->user->first_name, 0, 1) }}{{ substr($log->user->last_name, 0, 1) }}
                                                @else
                                                    <i class="fas fa-robot"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark">
                                                    @if($log->user)
                                                        {{ $log->user->first_name }} {{ $log->user->last_name }}
                                                    @else
                                                        System
                                                    @endif
                                                </div>
                                                <small class="text-muted">
                                                    @if($log->user)
                                                        {{ $log->user->email }}
                                                    @else
                                                        Automated Process
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge action-badge bg-{{ $log->action_color }} rounded-pill px-3 py-2">
                                            <i class="fas fa-{{ $log->action_icon }} me-1 small"></i>
                                            {{ ucfirst($log->action) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="description-container">
                                            <p class="mb-0 text-dark">{{ $log->description }}</p>
                                            @if($log->model_type && $log->model_id)
                                                <small class="text-muted">
                                                    {{ class_basename($log->model_type) }} #{{ $log->model_id }}
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ip-address">
                                            <code class="text-muted">{{ $log->ip_address }}</code>
                                            @if($log->user_agent)
                                                <small class="text-muted d-block mt-1">
                                                    {{ Str::limit($log->user_agent, 30) }}
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="timestamp-info text-end">
                                            <div class="fw-semibold text-dark">{{ $log->created_at->format('M d, Y') }}</div>
                                            <small class="text-muted">{{ $log->created_at->format('h:i A') }}</small>
                                            <div class="mt-1">
                                                <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="card-footer bg-white py-3 border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Page {{ $logs->currentPage() }} of {{ $logs->lastPage() }}
                        </div>
                        <div>
                            {{ $logs->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="empty-state-icon mb-4">
                        <i class="fas fa-history fa-4x text-light"></i>
                    </div>
                    <h4 class="text-muted mb-3">No activity logs found</h4>
                    <p class="text-muted mb-4">
                        No activities have been recorded yet.
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Row hover effects
        $('.activity-row').hover(
            function() {
                $(this).addClass('table-active');
            },
            function() {
                $(this).removeClass('table-active');
            }
        );
    });
</script>

<style>
    .header-icon-container {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    }
    
    .stat-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border-radius: 12px;
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    
    .stat-icon-container {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .user-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .action-badge {
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .empty-state-icon {
        width: 120px;
        height: 120px;
        background-color: #f8f9fa;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }
    
    .table th {
        border-top: none;
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6c757d;
        background-color: #f8f9fa;
    }
    
    .table td {
        vertical-align: middle;
        padding: 1rem 0.75rem;
    }
    
    .activity-row {
        transition: background-color 0.2s ease;
    }
    
    .card {
        border: none;
        border-radius: 12px;
    }
    
    .form-control, .form-select {
        border-radius: 8px;
    }
    
    .btn {
        border-radius: 8px;
        font-weight: 500;
    }
    
    /* Action badge colors */
    .bg-login {
        background-color: #d1ecf1 !important;
        color: #0c5460 !important;
    }
    
    .bg-create {
        background-color: #d1f0d9 !important;
        color: #155724 !important;
    }
    
    .bg-update {
        background-color: #fff3cd !important;
        color: #856404 !important;
    }
    
    .bg-delete {
        background-color: #f8d7da !important;
        color: #721c24 !important;
    }
    
    /* Custom scrollbar for table */
    .table-responsive::-webkit-scrollbar {
        height: 6px;
    }
    
    .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }
    
    /* Responsive design */
    @media (max-width: 768px) {
        .d-flex.justify-content-between.align-items-center.py-4 {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
        
        .header-icon-container {
            margin: 0 auto;
        }
        
        .table th, .table td {
            padding: 0.75rem 0.5rem;
            font-size: 0.875rem;
        }
        
        .user-avatar {
            width: 35px;
            height: 35px;
            font-size: 0.8rem;
        }
    }
</style>
@endpush