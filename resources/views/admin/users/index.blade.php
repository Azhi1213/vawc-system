<!-- File: resources/views/admin/users/index.blade.php -->
@extends('layouts.app')

@section('title', 'User Management - VAWC System')

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center py-4">
        <div class="d-flex align-items-center">
            <div class="header-icon-container bg-gradient-primary rounded-circle p-3 me-3 shadow-sm">
                <i class="fas fa-users-cog text-white fa-lg"></i>
            </div> 
            <div>
                <h1 class="h3 mb-1 fw-bold text-dark">User Management</h1>
                <p class="text-muted mb-0">Manage system users, roles, and permissions</p>
            </div>
        </div>
    </div>

    <!-- User Statistics -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-uppercase text-muted mb-2">Total Users</h6>
                            <h3 class="mb-0 fw-bold text-primary">{{ $users->total() }}</h3>
                            <small class="text-muted">All registered users</small>
                        </div>
                        <div class="stat-icon-container rounded-circle bg-primary bg-opacity-10">
                            <i class="fas fa-users text-primary"></i>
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
                            <h6 class="card-title text-uppercase text-muted mb-2">Active Users</h6>
                            <h3 class="mb-0 fw-bold text-success">{{ \App\Models\User::where('status', 'active')->count() }}</h3>
                            <small class="text-muted">Currently active</small>
                        </div>
                        <div class="stat-icon-container rounded-circle bg-success bg-opacity-10">
                            <i class="fas fa-user-check text-success"></i>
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
                            <h6 class="card-title text-uppercase text-muted mb-2">Officials</h6>
                            <h3 class="mb-0 fw-bold text-info">{{ \App\Models\User::where('role', 'barangay_official')->count() }}</h3>
                            <small class="text-muted">Barangay officials</small>
                        </div>
                        <div class="stat-icon-container rounded-circle bg-info bg-opacity-10">
                            <i class="fas fa-user-tie text-info"></i>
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
                            <h6 class="card-title text-uppercase text-muted mb-2">Residents</h6>
                            <h3 class="mb-0 fw-bold text-warning">{{ \App\Models\User::where('role', 'resident')->count() }}</h3>
                            <small class="text-muted">Registered residents</small>
                        </div>
                        <div class="stat-icon-container rounded-circle bg-warning bg-opacity-10">
                            <i class="fas fa-user text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <div class="row g-3">
                <div class="col-md-12">
                    <div class="d-flex align-items-center p-3 border rounded-3 bg-light">
                        <div class="flex-shrink-0 me-3">
                            <i class="fas fa-search fa-2x text-muted"></i>
                        </div>
                        <div class="flex-grow-1">
                            <input type="text" class="form-control border-0 bg-transparent" placeholder="Search users..." id="userSearch">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <h5 class="mb-0">
                <i class="fas fa-list me-2 text-primary"></i>
                User Directory
                <span class="badge bg-primary ms-2">{{ $users->count() }}</span>
            </h5>
        </div>
        <div class="card-body p-0">
            @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">User Profile</th>
                                <th>Role</th>
                                <th>Contact Info</th>
                                <th>Status</th>
                                <th>Registration</th>
                                <th>Activity</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr class="user-row" data-user-id="{{ $user->id }}">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar-container me-3">
                                                @if($user->profile_picture)
                                                    <img src="{{ asset('storage/' . $user->profile_picture) }}" 
                                                         alt="{{ $user->full_name }}" 
                                                         class="user-avatar-img {{ $user->role === 'admin' ? 'avatar-admin' : 
                                                                                ($user->role === 'barangay_official' ? 'avatar-official' : 'avatar-resident') }}">
                                                @else
                                                    <div class="user-avatar {{ $user->role === 'admin' ? 'avatar-admin' : 
                                                                             ($user->role === 'barangay_official' ? 'avatar-official' : 'avatar-resident') }}">
                                                        {{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark">{{ $user->full_name }}</div>
                                                <small class="text-muted d-block">{{ $user->email }}</small>
                                                <small class="text-muted">ID: {{ $user->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge role-badge 
                                            {{ $user->role === 'admin' ? 'bg-danger' : 
                                               ($user->role === 'barangay_official' ? 'bg-primary' : 'bg-secondary') }}">
                                            <i class="fas {{ $user->role === 'admin' ? 'fa-crown' : 
                                                           ($user->role === 'barangay_official' ? 'fa-user-tie' : 'fa-user') }} me-1"></i>
                                            {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="contact-info">
                                            @if($user->phone)
                                                <div class="d-flex align-items-center mb-1">
                                                    <i class="fas fa-phone text-muted me-2 small"></i>
                                                    <small>{{ $user->phone }}</small>
                                                </div>
                                            @endif
                                            @if($user->address)
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-map-marker-alt text-muted me-2 small"></i>
                                                    <small class="text-muted">{{ Str::limit($user->address, 25) }}</small>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge status-badge bg-{{ $user->status === 'active' ? 'success' : 'warning' }} rounded-pill px-3 py-2">
                                            <i class="fas fa-circle me-1 small"></i>
                                            {{ ucfirst($user->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="registration-info">
                                            <div class="fw-semibold">{{ $user->created_at->format('M d, Y') }}</div>
                                            <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="activity-info">
                                            @if($user->role === 'resident')
                                                <div class="d-flex align-items-center mb-1">
                                                    <i class="fas fa-file-alt text-primary me-2 small"></i>
                                                    <span class="fw-semibold">{{ $user->incidents()->count() }}</span>
                                                    <small class="text-muted ms-1">reports</small>
                                                </div>
                                                <small class="text-muted">{{ $user->incidents()->where('created_at', '>=', now()->subMonth())->count() }} this month</small>
                                            @elseif($user->role === 'barangay_official')
                                                <div class="d-flex align-items-center mb-1">
                                                    <i class="fas fa-tasks text-info me-2 small"></i>
                                                    <span class="fw-semibold">{{ $user->assignedIncidents()->count() }}</span>
                                                    <small class="text-muted ms-1">assigned</small>
                                                </div>
                                                <small class="text-muted">{{ $user->issuedBPOs()->count() }} BPOs issued</small>
                                            @else
                                                <small class="text-muted">System Administrator</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group btn-group-sm action-buttons">
                                            <a href="{{ route('admin.users.edit', $user) }}" 
                                               class="btn btn-outline-primary rounded-start-pill" 
                                               title="Edit User"
                                               data-bs-toggle="tooltip">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($user->id !== auth()->id())
                                                <button type="button" 
                                                        class="btn btn-outline-{{ $user->status === 'active' ? 'warning' : 'success' }}"
                                                        onclick="toggleUserStatus({{ $user->id }}, '{{ $user->status }}')"
                                                        title="{{ $user->status === 'active' ? 'Deactivate' : 'Activate' }} User"
                                                        data-bs-toggle="tooltip">
                                                    <i class="fas fa-{{ $user->status === 'active' ? 'user-times' : 'user-check' }}"></i>
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-outline-danger rounded-end-pill"
                                                        onclick="deleteUser({{ $user->id }}, '{{ $user->full_name }}')"
                                                        title="Delete User"
                                                        data-bs-toggle="tooltip">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @else
                                                <span class="btn btn-outline-secondary rounded-end-pill" title="Current User">
                                                    <i class="fas fa-user"></i>
                                                </span>
                                            @endif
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
                            Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users
                        </div>
                        <div>
                            {{ $users->withQueryString()->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="empty-state-icon mb-4">
                        <i class="fas fa-users-slash fa-4x text-light"></i>
                    </div>
                    <h4 class="text-muted mb-3">No users found</h4>
                    <p class="text-muted mb-4">No users match the current filter criteria.</p>
                    <a href="{{ route('admin.users') }}" class="btn btn-primary">
                        <i class="fas fa-refresh me-2"></i>Reset Filters
                    </a>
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

        // User search functionality
        $('#userSearch').on('input', function() {
            const searchTerm = $(this).val().toLowerCase();
            $('.user-row').each(function() {
                const userName = $(this).find('.fw-semibold').text().toLowerCase();
                const userEmail = $(this).find('.text-muted').first().text().toLowerCase();
                if (userName.includes(searchTerm) || userEmail.includes(searchTerm)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Row hover effects
        $('.user-row').hover(
            function() {
                $(this).addClass('table-active');
            },
            function() {
                $(this).removeClass('table-active');
            }
        );
    });

    function toggleUserStatus(userId, currentStatus) {
        const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
        const action = newStatus === 'active' ? 'activate' : 'deactivate';
        const actionText = newStatus === 'active' ? 'activation' : 'deactivation';
        
        if (confirm(`Are you sure you want to ${action} this user?`)) {
            showLoadingState(userId);
            
            fetch(`/admin/users/${userId}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ status: newStatus })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error updating user status');
                    removeLoadingState(userId);
                }
            })
            .catch(error => {
                alert('Error updating user status');
                removeLoadingState(userId);
            });
        }
    }

    function deleteUser(userId, userName) {
        if (confirm(`Are you sure you want to delete ${userName}? This action cannot be undone.`)) {
            if (confirm('This will permanently delete the user and all their data. Are you absolutely sure?')) {
                showLoadingState(userId);
                
                fetch(`/admin/users/${userId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error deleting user');
                        removeLoadingState(userId);
                    }
                })
                .catch(error => {
                    alert('Error deleting user');
                    removeLoadingState(userId);
                });
            }
        }
    }

    function showLoadingState(userId) {
        $(`[data-user-id="${userId}"] .action-buttons`).html(
            '<div class="spinner-border spinner-border-sm text-primary" role="status"></div>'
        );
    }

    function removeLoadingState(userId) {
        // This would need to be handled by reloading the action buttons
        location.reload();
    }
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
    
    /* Profile Picture Styles */
    .user-avatar-container {
        position: relative;
    }
    
    .user-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: white;
        font-size: 0.9rem;
        border: 2px solid white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }
    
    .user-avatar-img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        object-position: center;
        border: 2px solid white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }
    
    .avatar-admin {
        background: linear-gradient(135deg, #dc3545, #c82333);
    }
    
    .avatar-official {
        background: linear-gradient(135deg, #0d6efd, #0b5ed7);
    }
    
    .avatar-resident {
        background: linear-gradient(135deg, #6c757d, #5a6268);
    }
    
    /* Square avatar variant (if needed) */
    .user-avatar-square {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: white;
        font-size: 0.9rem;
        border: 2px solid white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }
    
    .user-avatar-img-square {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        object-fit: cover;
        object-position: center;
        border: 2px solid white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }
    
    .role-badge {
        font-size: 0.75rem;
        padding: 0.5rem 0.75rem;
    }
    
    .status-badge {
        font-size: 0.75rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .status-badge:hover {
        transform: scale(1.05);
    }
    
    .action-buttons .btn {
        border-radius: 0;
        margin: 0 1px;
    }
    
    .action-buttons .btn:first-child {
        border-top-left-radius: 50rem;
        border-bottom-left-radius: 50rem;
    }
    
    .action-buttons .btn:last-child {
        border-top-right-radius: 50rem;
        border-bottom-right-radius: 50rem;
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
    
    .user-row {
        transition: background-color 0.2s ease;
    }
    
    .contact-info, .registration-info, .activity-info {
        font-size: 0.875rem;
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
    
    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }
    
    /* Ensure images maintain aspect ratio and fit properly */
    .user-avatar-img {
        object-fit: cover;
        object-position: center;
    }
    
    /* Loading state for images */
    .user-avatar-img.loading {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
    }
    
    @keyframes loading {
        0% {
            background-position: 200% 0;
        }
        100% {
            background-position: -200% 0;
        }
    }
</style>
@endpush