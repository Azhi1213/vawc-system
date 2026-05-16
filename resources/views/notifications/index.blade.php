<!-- File: resources/views/notifications/index.blade.php -->
@extends('layouts.app')

@section('title', 'Notifications - VAWC System')

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center py-4">
        <div class="d-flex align-items-center">
            <div class="header-icon-container bg-gradient-primary rounded-circle p-3 me-3 shadow-sm">
                <i class="fas fa-bell text-white fa-lg"></i>
            </div>
            <div>
                <h1 class="h3 mb-1 fw-bold text-dark">Notifications</h1>
                <p class="text-muted mb-0">Stay updated with your system alerts and activities</p>
            </div>
        </div>
        <div class="d-flex align-items-center">
            <div class="me-3">
                <span class="badge bg-primary rounded-pill px-3 py-2">
                    <i class="fas fa-bell me-1"></i>
                    {{ auth()->user()->unreadNotifications->count() }} Unread
                </span>
            </div>
            <div class="btn-group">
                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" onclick="markAllAsRead()">
                    <i class="fas fa-check-double me-1"></i>Mark All Read
                </button>
                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="clearAllNotifications()">
                    <i class="fas fa-trash me-1"></i>Clear All
                </button>
            </div>
        </div>
    </div>

    <!-- Notification Stats -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-uppercase text-muted mb-2">Total</h6>
                            <h3 class="mb-0 fw-bold text-primary">{{ $notifications->total() }}</h3>
                        </div>
                        <div class="stat-icon-container rounded-circle bg-primary bg-opacity-10">
                            <i class="fas fa-bell text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-uppercase text-muted mb-2">Unread</h6>
                            <h3 class="mb-0 fw-bold text-warning">{{ auth()->user()->unreadNotifications->count() }}</h3>
                        </div>
                        <div class="stat-icon-container rounded-circle bg-warning bg-opacity-10">
                            <i class="fas fa-circle text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-uppercase text-muted mb-2">Today</h6>
                            <h3 class="mb-0 fw-bold text-info">{{ $todayCount }}</h3>
                        </div>
                        <div class="stat-icon-container rounded-circle bg-info bg-opacity-10">
                            <i class="fas fa-calendar-day text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-uppercase text-muted mb-2">This Week</h6>
                            <h3 class="mb-0 fw-bold text-success">{{ $weekCount }}</h3>
                        </div>
                        <div class="stat-icon-container rounded-circle bg-success bg-opacity-10">
                            <i class="fas fa-calendar-week text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 py-3">
            <ul class="nav nav-tabs nav-tabs-custom card-header-tabs border-0" id="notificationTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">
                        <i class="fas fa-list me-2"></i>All Notifications
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="unread-tab" data-bs-toggle="tab" data-bs-target="#unread" type="button" role="tab">
                        <i class="fas fa-circle me-2"></i>Unread
                        <span class="badge bg-warning ms-2">{{ auth()->user()->unreadNotifications->count() }}</span>
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body p-0">
            <div class="tab-content" id="notificationTabsContent">
                <!-- All Notifications Tab -->
                <div class="tab-pane fade show active" id="all" role="tabpanel">
                    @if($notifications->count() > 0)
                        <div class="notification-list">
                            @foreach($notifications as $notification)
                                <div class="notification-item {{ $notification->read_at ? 'read' : 'unread' }}" 
                                     data-notification-id="{{ $notification->id }}">
                                    <div class="notification-indicator"></div>
                                    <div class="notification-icon">
                                        @switch($notification->data['type'] ?? 'general')
                                            @case('incident')
                                                <i class="fas fa-exclamation-triangle text-warning"></i>
                                                @break
                                            @case('update')
                                                <i class="fas fa-sync-alt text-info"></i>
                                                @break
                                            @case('success')
                                                <i class="fas fa-check-circle text-success"></i>
                                                @break
                                            @case('warning')
                                                <i class="fas fa-exclamation-circle text-danger"></i>
                                                @break
                                            @default
                                                <i class="fas fa-bell text-primary"></i>
                                        @endswitch
                                    </div>
                                    <div class="notification-content">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <h6 class="notification-title mb-0">{{ $notification->data['title'] ?? 'Notification' }}</h6>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-link text-muted p-0" type="button" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow">
                                                    @if(!$notification->read_at)
                                                        <li>
                                                            <a class="dropdown-item" href="#" onclick="markAsRead('{{ $notification->id }}')">
                                                                <i class="fas fa-check me-2"></i>Mark as Read
                                                            </a>
                                                        </li>
                                                    @endif
                                                    <li>
                                                        <a class="dropdown-item text-danger" href="#" onclick="deleteNotification('{{ $notification->id }}')">
                                                            <i class="fas fa-trash me-2"></i>Delete
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <p class="notification-message mb-2">{{ $notification->data['message'] ?? 'No message content' }}</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>
                                                {{ $notification->created_at->diffForHumans() }}
                                            </small>
                                            @if(isset($notification->data['action_url']))
                                                <a href="{{ $notification->data['action_url'] }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                    View Details
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="empty-state-icon mb-4">
                                <i class="fas fa-bell-slash fa-4x text-light"></i>
                            </div>
                            <h4 class="text-muted mb-3">No notifications yet</h4>
                            <p class="text-muted mb-4">You'll see important updates and alerts here when they arrive.</p>
                        </div>
                    @endif
                </div>

                <!-- Unread Notifications Tab -->
                <div class="tab-pane fade" id="unread" role="tabpanel">
                    @php
                        $unreadNotifications = auth()->user()->unreadNotifications;
                    @endphp
                    @if($unreadNotifications->count() > 0)
                        <div class="notification-list">
                            @foreach($unreadNotifications as $notification)
                                <div class="notification-item unread" data-notification-id="{{ $notification->id }}">
                                    <div class="notification-indicator"></div>
                                    <div class="notification-icon">
                                        <i class="fas fa-circle text-primary"></i>
                                    </div>
                                    <div class="notification-content">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <h6 class="notification-title mb-0">{{ $notification->data['title'] ?? 'Notification' }}</h6>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-link text-muted p-0" type="button" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow">
                                                    <li>
                                                        <a class="dropdown-item" href="#" onclick="markAsRead('{{ $notification->id }}')">
                                                            <i class="fas fa-check me-2"></i>Mark as Read
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item text-danger" href="#" onclick="deleteNotification('{{ $notification->id }}')">
                                                            <i class="fas fa-trash me-2"></i>Delete
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <p class="notification-message mb-2">{{ $notification->data['message'] ?? 'No message content' }}</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>
                                                {{ $notification->created_at->diffForHumans() }}
                                            </small>
                                            @if(isset($notification->data['action_url']))
                                                <a href="{{ $notification->data['action_url'] }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                    View Details
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="empty-state-icon mb-4">
                                <i class="fas fa-inbox fa-4x text-light"></i>
                            </div>
                            <h4 class="text-muted mb-3">No unread notifications</h4>
                            <p class="text-muted mb-4">You're all caught up! No unread notifications.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if($notifications->count() > 0)
            <div class="card-footer bg-white py-3 border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        Showing {{ $notifications->firstItem() }} to {{ $notifications->lastItem() }} of {{ $notifications->total() }} notifications
                    </div>
                    <div>
                        {{ $notifications->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    function markAllAsRead() {
        if (confirm('Mark all notifications as read?')) {
            fetch('{{ route("notifications.mark-all-read") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            }).then(response => {
                if (response.ok) {
                    location.reload();
                }
            });
        }
    }
    
    function clearAllNotifications() {
        if (confirm('Clear all notifications? This action cannot be undone.')) {
            fetch('{{ route("notifications.clear-all") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            }).then(response => {
                if (response.ok) {
                    location.reload();
                }
            });
        }
    }

    function markAsRead(notificationId) {
        fetch(`/notifications/${notificationId}/mark-read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        }).then(response => {
            if (response.ok) {
                // Update UI without reload
                const notificationItem = document.querySelector(`[data-notification-id="${notificationId}"]`);
                if (notificationItem) {
                    notificationItem.classList.remove('unread');
                    notificationItem.classList.add('read');
                    notificationItem.querySelector('.notification-indicator').style.backgroundColor = '#6c757d';
                    // Update unread count
                    const unreadBadge = document.querySelector('.badge.bg-primary');
                    const currentCount = parseInt(unreadBadge.textContent);
                    unreadBadge.textContent = `${currentCount - 1} Unread`;
                }
            }
        });
    }

    function deleteNotification(notificationId) {
        if (confirm('Delete this notification?')) {
            fetch(`/notifications/${notificationId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).then(response => {
                if (response.ok) {
                    // Remove from UI
                    const notificationItem = document.querySelector(`[data-notification-id="${notificationId}"]`);
                    if (notificationItem) {
                        notificationItem.style.opacity = '0';
                        setTimeout(() => {
                            notificationItem.remove();
                            // Check if list is empty and show empty state
                            if (document.querySelectorAll('.notification-item').length === 0) {
                                location.reload();
                            }
                        }, 300);
                    }
                }
            });
        }
    }

    // Auto-refresh notifications every 30 seconds
    setInterval(() => {
        const unreadCount = {{ auth()->user()->unreadNotifications->count() }};
        fetch('{{ route("notifications.unread-count") }}')
            .then(response => response.json())
            .then(data => {
                if (data.count !== unreadCount) {
                    // Update unread badge
                    document.querySelector('.badge.bg-primary').textContent = `${data.count} Unread`;
                    // Update unread tab badge
                    const unreadTabBadge = document.querySelector('#unread-tab .badge');
                    if (unreadTabBadge) {
                        unreadTabBadge.textContent = data.count;
                    }
                }
            });
    }, 30000);

    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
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
        background: linear-gradient(135deg, #4a154b, #6a1b9a) !important;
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
    
    .nav-tabs-custom .nav-link {
        border: none;
        color: #6c757d;
        font-weight: 500;
        padding: 0.75rem 1.5rem;
        border-radius: 8px 8px 0 0;
        margin-right: 0.5rem;
        transition: all 0.3s ease;
    }
    
    .nav-tabs-custom .nav-link.active {
        color: #4a154b;
        background-color: rgba(74, 21, 75, 0.1);
        border-bottom: 3px solid #4a154b;
    }
    
    .nav-tabs-custom .nav-link:hover {
        color: #4a154b;
        background-color: rgba(74, 21, 75, 0.05);
    }
    
    .notification-list {
        max-height: 600px;
        overflow-y: auto;
    }
    
    .notification-item {
        display: flex;
        align-items: flex-start;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f1f3f4;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .notification-item:last-child {
        border-bottom: none;
    }
    
    .notification-item:hover {
        background-color: #f8f9fa;
    }
    
    .notification-item.unread {
        background-color: rgba(74, 21, 75, 0.03);
    }
    
    .notification-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #4a154b;
        margin-top: 0.5rem;
        margin-right: 1rem;
        flex-shrink: 0;
    }
    
    .notification-item.read .notification-indicator {
        background-color: #6c757d;
    }
    
    .notification-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        flex-shrink: 0;
    }
    
    .notification-content {
        flex: 1;
        min-width: 0;
    }
    
    .notification-title {
        font-weight: 600;
        color: #2d3748;
    }
    
    .notification-item.read .notification-title {
        color: #6c757d;
    }
    
    .notification-message {
        color: #4a5568;
        line-height: 1.5;
    }
    
    .notification-item.read .notification-message {
        color: #6c757d;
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
    
    .card {
        border: none;
        border-radius: 12px;
    }
    
    .dropdown-menu {
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        border-radius: 8px;
    }
    
    .dropdown-item {
        padding: 0.5rem 1rem;
        border-radius: 4px;
        margin: 0.125rem 0.5rem;
        width: auto;
    }
    
    /* Custom scrollbar for notification list */
    .notification-list::-webkit-scrollbar {
        width: 6px;
    }
    
    .notification-list::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }
    
    .notification-list::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }
    
    .notification-list::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    /* --- Custom tab colors --- */
    /* Default (inactive) state */
    #all-tab.nav-link {
        color: #4a154b; /* purple for All */
    }
    #unread-tab.nav-link {
        color: #d39e00; /* amber/yellow for Unread */
    }

    /* Active state */
    #all-tab.nav-link.active {
        color: #fff;
        background-color: #4a154b;
        border-bottom: 3px solid #4a154b;
    }
    #unread-tab.nav-link.active {
        color: #fff;
        background-color: #ffc107;
        border-bottom: 3px solid #ffc107;
    }

    /* Hover effect */
    #all-tab.nav-link:hover {
        background-color: rgba(74, 21, 75, 0.1);
    }
    #unread-tab.nav-link:hover {
        background-color: rgba(255, 193, 7, 0.1);
    }
</style>

@endpush