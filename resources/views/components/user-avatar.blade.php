<!-- File: resources/views/components/user-avatar.blade.php -->
@props(['user', 'size' => 'default', 'showBadge' => false])

@php
    $sizeClass = match($size) {
        'xs' => 'profile-picture-xs',
        'sm' => 'profile-picture-sm',
        'md' => 'profile-picture-md',
        'lg' => 'profile-picture-lg',
        'table' => 'profile-picture-table',
        default => 'profile-picture',
    };
    
    $initialsSizeClass = match($size) {
        'xs' => 'profile-initials-xs',
        'sm' => 'profile-initials-sm',
        'md' => 'profile-initials-md',
        'lg' => 'profile-initials-lg',
        'table' => 'profile-initials-table',
        default => 'profile-initials',
    };

    // Role-based gradient classes
    $roleClass = match($user->role ?? 'resident') {
        'admin' => 'avatar-admin',
        'barangay_official' => 'avatar-official',
        default => 'avatar-resident',
    };
@endphp

<div class="position-relative d-inline-block">
    @if($user->profile_picture)
        <img src="{{ asset('storage/' . $user->profile_picture) }}" 
             alt="{{ $user->full_name }}" 
             class="{{ $sizeClass }}"
             {{ $attributes }}>
    @else
        <div class="{{ $initialsSizeClass }} {{ $roleClass }}" {{ $attributes }}>
            {{ $user->initials }}
        </div>
    @endif
    
    @if($showBadge && isset($user->role))
        <span class="position-absolute bottom-0 end-0 translate-middle-y badge rounded-pill 
            {{ $user->role === 'admin' ? 'bg-danger' : ($user->role === 'barangay_official' ? 'bg-primary' : 'bg-secondary') }}"
            style="font-size: 0.6rem; padding: 0.25rem 0.4rem;">
            <i class="fas {{ $user->role === 'admin' ? 'fa-crown' : ($user->role === 'barangay_official' ? 'fa-user-tie' : 'fa-user') }}"></i>
        </span>
    @endif
</div>