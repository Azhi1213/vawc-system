<!-- File: resources/views/profile/show.blade.php -->
@extends('layouts.app')

@section('title', 'My Profile - VAWC System')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center py-4">
        <div>
            <h1 class="h3 mb-1 fw-bold text-gray-800">
                <i class="fas fa-user me-2 text-primary"></i>My Profile
            </h1>
            <p class="text-muted mb-0">View and manage your personal information</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="btn btn-primary">
            <i class="fas fa-edit me-2"></i>Edit Profile
        </a>
    </div>

    <div class="row">
        <!-- Profile Picture and Basic Info -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <div class="mb-4">
                        @if(auth()->user()->profile_picture)
                            <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" 
                                 alt="{{ auth()->user()->full_name }}" 
                                 class="profile-picture-lg mb-3">
                        @else
                            <div class="profile-initials profile-initials-lg mb-3 mx-auto">
                                {{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}{{ strtoupper(substr(auth()->user()->last_name, 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    <h4 class="fw-bold mb-1">{{ auth()->user()->full_name }}</h4>
                    <p class="text-muted mb-3">{{ auth()->user()->email }}</p>

                    <div class="mb-3">
                        @if(auth()->user()->isAdmin())
                            <span class="badge bg-danger px-3 py-2">
                                <i class="fas fa-shield-alt me-1"></i>Administrator
                            </span>
                        @elseif(auth()->user()->isBarangayOfficial())
                            <span class="badge bg-primary px-3 py-2">
                                <i class="fas fa-user-tie me-1"></i>Barangay Official
                            </span>
                        @else
                            <span class="badge bg-info px-3 py-2">
                                <i class="fas fa-user me-1"></i>Resident
                            </span>
                        @endif
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary">
                            <i class="fas fa-edit me-2"></i>Edit Profile
                        </a>
                        <a href="{{ route('change-password') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-lock me-2"></i>Change Password
                        </a>
                    </div>
                </div>
            </div>

            <!-- Account Stats -->
            <div class="card shadow mt-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="fas fa-chart-line me-2"></i>Account Statistics
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Member Since</span>
                        <strong>{{ auth()->user()->created_at->format('M d, Y') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Last Login</span>
                        <strong>{{ auth()->user()->updated_at->diffForHumans() }}</strong>
                    </div>
                    @if(!auth()->user()->isAdmin())
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Total Reports</span>
                        <strong class="badge bg-primary">{{ auth()->user()->incidents()->count() }}</strong>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Detailed Information -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="fas fa-info-circle me-2"></i>Personal Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="text-muted small">First Name</label>
                            <p class="fw-bold mb-3">{{ auth()->user()->first_name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Last Name</label>
                            <p class="fw-bold mb-3">{{ auth()->user()->last_name }}</p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="text-muted small">Email Address</label>
                            <p class="fw-bold mb-3">
                                <i class="fas fa-envelope text-primary me-2"></i>{{ auth()->user()->email }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Phone Number</label>
                            <p class="fw-bold mb-3">
                                <i class="fas fa-phone text-primary me-2"></i>
                                {{ auth()->user()->phone ?? 'Not provided' }}
                            </p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <label class="text-muted small">Address</label>
                            <p class="fw-bold mb-3">
                                <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                {{ auth()->user()->address ?? 'Not provided' }}
                            </p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="text-muted small">Date of Birth</label>
                            <p class="fw-bold mb-3">
                                <i class="fas fa-birthday-cake text-primary me-2"></i>
                                {{ auth()->user()->date_of_birth ? auth()->user()->date_of_birth->format('F d, Y') : 'Not provided' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Gender</label>
                            <p class="fw-bold mb-3">
                                <i class="fas fa-venus-mars text-primary me-2"></i>
                                {{ auth()->user()->gender ? ucfirst(auth()->user()->gender) : 'Not provided' }}
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label class="text-muted small">Account Role</label>
                            <p class="fw-bold mb-3">
                                <i class="fas fa-user-tag text-primary me-2"></i>
                                {{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Account Status</label>
                            <p class="fw-bold mb-3">
                                @if(auth()->user()->email_verified_at)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i>Verified
                                    </span>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="fas fa-exclamation-circle me-1"></i>Unverified
                                    </span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Settings -->
            <div class="card shadow mt-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="fas fa-shield-alt me-2"></i>Security Settings
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <div>
                            <h6 class="mb-1">Password</h6>
                            <p class="text-muted small mb-0">Last changed {{ auth()->user()->updated_at->diffForHumans() }}</p>
                        </div>
                        <a href="{{ route('change-password') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-key me-1"></i>Change Password
                        </a>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Two-Factor Authentication</h6>
                            <p class="text-muted small mb-0">Add an extra layer of security</p>
                        </div>
                        <span class="badge bg-secondary">Coming Soon</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .profile-picture-lg, .profile-initials-lg {
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    
    .card {
        border-radius: 15px;
        overflow: hidden;
    }
    
    .border-bottom {
        border-color: #e3e6f0 !important;
    }
</style>
@endpush