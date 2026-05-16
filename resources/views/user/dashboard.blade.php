<!-- File: resources/views/user/dashboard.blade.php -->
@extends('layouts.app')

@section('title', 'My Dashboard - VAWC System')

@section('content')
<div class="dashboard-container">
    <!-- Header Section -->
    <div class="dashboard-header">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
            <div class="header-content">
                <h1 class="h2">
                    <i class="fas fa-tachometer-alt me-2"></i>Welcome, {{ auth()->user()->full_name }}
                </h1>
                <p class="text-muted mb-0">Here's an overview of your reports and activities</p>
            </div>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a href="{{ route('incidents.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus-circle me-2"></i>Report New Incident
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-0 shadow h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-uppercase fw-bold">Total Reports</div>
                            <div class="h2 mb-0 fw-bold">{{ $stats['total_reports'] }}</div>
                            <div class="small mt-1 opacity-75">All submitted reports</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-file-alt fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-0 shadow h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-uppercase fw-bold">Pending</div>
                            <div class="h2 mb-0 fw-bold">{{ $stats['pending_reports'] }}</div>
                            <div class="small mt-1 opacity-75">Awaiting action</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-clock fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-0 shadow h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-uppercase fw-bold">Resolved</div>
                            <div class="h2 mb-0 fw-bold">{{ $stats['resolved_reports'] }}</div>
                            <div class="small mt-1 opacity-75">Completed cases</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-check-circle fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-0 shadow h-100" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-uppercase fw-bold">Notifications</div>
                            <div class="h2 mb-0 fw-bold">{{ $stats['unread_notifications'] }}</div>
                            <div class="small mt-1 opacity-75">Unread messages</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-bell fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Recent Reports -->
        <div class="col-lg-8">
            <div class="card shadow h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="m-0 fw-bold">
                        <i class="fas fa-list me-2"></i>Recent Reports
                    </h5>
                </div>
                <div class="card-body">
                    @if($incidents->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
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
                                                    <div class="incident-type-icon me-3">
                                                        <i class="fas fa-file-medical-alt text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <strong>{{ $incident->incident_type }}</strong>
                                                        <div class="text-muted small mt-1">{{ Str::limit($incident->description, 50) }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-gray-800 small">{{ \Carbon\Carbon::parse($incident->incident_date)->format('M d, Y') }}</div>
                                                <div class="text-muted small">{{ \Carbon\Carbon::parse($incident->incident_date)->format('h:i A') }}</div>
                                            </td>
                                            <td>
                                                <span class="badge status-badge bg-{{ $incident->status_color }} rounded-pill px-3 py-2">
                                                    <i class="fas fa-circle me-1 small"></i>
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
                                                    @if($incident->status === 'pending')
                                                        <a href="{{ route('incidents.edit', $incident) }}" 
                                                           class="btn btn-outline-secondary"
                                                           title="Edit Report">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('incidents.index') }}" class="btn btn-outline-primary">
                                <i class="fas fa-list me-1"></i>View All Reports
                            </a>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="empty-state-icon mb-3">
                                <i class="fas fa-file-alt fa-4x text-muted"></i>
                            </div>
                            <h5 class="text-muted">No reports yet</h5>
                            <p class="text-muted mb-4">Start by creating your first incident report</p>
                            <a href="{{ route('incidents.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>Create Report
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Content -->
        <div class="col-lg-4">
            <div class="sidebar-sticky">
                <!-- Recent Notifications -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="m-0 fw-bold">
                            <i class="fas fa-bell me-2"></i>Recent Notifications
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="notification-container">
                            @if($notifications->count() > 0)
                                <div class="notification-list">
                                    @foreach($notifications as $notification)
                                        <div class="notification-item d-flex align-items-start p-3 border-bottom {{ $notification->is_read ? 'bg-white' : 'bg-warning bg-opacity-10' }}">
                                            <div class="flex-shrink-0 me-3">
                                                @if($notification->type === 'success')
                                                    <div class="notification-icon bg-success rounded-circle d-flex align-items-center justify-content-center">
                                                        <i class="fas fa-check text-white fa-sm"></i>
                                                    </div>
                                                @elseif($notification->type === 'warning')
                                                    <div class="notification-icon bg-warning rounded-circle d-flex align-items-center justify-content-center">
                                                        <i class="fas fa-exclamation-triangle text-white fa-sm"></i>
                                                    </div>
                                                @elseif($notification->type === 'error')
                                                    <div class="notification-icon bg-danger rounded-circle d-flex align-items-center justify-content-center">
                                                        <i class="fas fa-times text-white fa-sm"></i>
                                                    </div>
                                                @else
                                                    <div class="notification-icon bg-info rounded-circle d-flex align-items-center justify-content-center">
                                                        <i class="fas fa-info text-white fa-sm"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1 fw-bold text-dark">{{ $notification->title }}</h6>
                                                <p class="mb-2 small text-muted">{{ $notification->message }}</p>
                                                <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                            </div>
                                            @if(!$notification->is_read)
                                                <div class="flex-shrink-0 ms-2">
                                                    <span class="badge bg-warning rounded-pill">New</span>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                                <div class="text-center p-3 border-top">
                                    <a href="{{ route('notifications.index') }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-bell me-1"></i>View All Notifications
                                    </a>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <div class="empty-state-icon mb-3">
                                        <i class="fas fa-bell-slash fa-3x text-muted"></i>
                                    </div>
                                    <p class="text-muted mb-0">No notifications</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="m-0 fw-bold">
                            <i class="fas fa-bolt me-2"></i>Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2 mb-3">
                            <a href="{{ route('incidents.create') }}" class="btn btn-primary btn-action">
                                <i class="fas fa-plus me-2"></i>Report Incident
                            </a>
                            <a href="{{ route('incidents.index') }}" class="btn btn-outline-secondary btn-action">
                                <i class="fas fa-list me-2"></i>My Reports
                            </a>
                            <a href="{{ route('notifications.index') }}" class="btn btn-outline-info btn-action">
                                <i class="fas fa-bell me-2"></i>Notifications
                            </a>
                        </div>

                        <hr class="my-3">

                        <div class="emergency-contacts">
                            <h6 class="text-danger fw-bold mb-3 text-center">
                                <i class="fas fa-exclamation-triangle me-2"></i>Emergency Contacts
                            </h6>
                            <div class="contact-list">
                                <div class="contact-item d-flex align-items-center mb-2 p-2 rounded bg-light">
                                    <div class="contact-icon me-3 text-danger">
                                        <i class="fas fa-phone-alt"></i>
                                    </div>
                                    <div>
                                        <div class="fw-medium small">Emergency Hotline</div>
                                        <div class="text-danger fw-bold">8888</div>
                                    </div>
                                </div>
                                <div class="contact-item d-flex align-items-center mb-2 p-2 rounded bg-light">
                                    <div class="contact-icon me-3 text-primary">
                                        <i class="fas fa-sms"></i>
                                    </div>
                                    <div>
                                        <div class="fw-medium small">Text HELP to</div>
                                        <div class="text-primary fw-bold">2366</div>
                                    </div>
                                </div>
                                <div class="contact-item d-flex align-items-center p-2 rounded bg-light">
                                    <div class="contact-icon me-3 text-success">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <div>
                                        <div class="fw-medium small">Police</div>
                                        <div class="text-success fw-bold">911</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.dashboard-container {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.dashboard-header {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    border-radius: 10px;
    padding: 0 1rem;
    margin-bottom: 1.5rem;
}

.stat-card {
    border-radius: 12px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}

.stat-icon {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.card-header {
    border-radius: 10px 10px 0 0 !important;
    padding: 1rem 1.25rem;
}

.incident-type-icon {
    width: 40px;
    height: 40px;
    background-color: #e9ecef;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.status-badge {
    font-size: 0.75rem;
}

.notification-icon {
    width: 32px;
    height: 32px;
    flex-shrink: 0;
}

.notification-container {
    max-height: 400px;
    overflow-y: auto;
}

.notification-list {
    min-height: 200px;
}

.notification-item {
    transition: all 0.2s ease;
    border-left: 3px solid transparent;
}

.notification-item:hover {
    background-color: #f8f9fa !important;
    border-left-color: #0d6efd;
}

.notification-item:last-child {
    border-bottom: none !important;
}

.btn-action {
    padding: 0.75rem 1rem;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.2s ease;
    text-align: left;
}

.btn-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.contact-icon {
    width: 36px;
    height: 36px;
    background-color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    flex-shrink: 0;
}

.contact-item {
    transition: all 0.2s ease;
}

.contact-item:hover {
    transform: translateX(5px);
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

.empty-state-icon {
    opacity: 0.7;
}

.table-responsive {
    border-radius: 8px;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table td {
    vertical-align: middle;
    padding: 1rem 0.75rem;
}

.sidebar-sticky {
    position: sticky;
    top: 20px;
}

.notification-container::-webkit-scrollbar {
    width: 6px;
}

.notification-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.notification-container::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
}

.notification-container::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Responsive adjustments */
@media (max-width: 991.98px) {
    .sidebar-sticky {
        position: static;
    }
    
    .notification-container {
        max-height: 300px;
    }
}

@media (max-width: 767.98px) {
    .dashboard-header {
        text-align: center;
        padding: 1rem;
    }
    
    .header-content {
        margin-bottom: 1rem;
    }
    
    .btn-toolbar {
        justify-content: center;
    }
    
    .stat-card .card-body {
        padding: 1.25rem;
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
    }
}
</style>
@endsection