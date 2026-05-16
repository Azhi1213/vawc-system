<!-- File: resources/views/profile/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Edit Profile - VAWC System')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center py-4">
        <div>
            <h1 class="h3 mb-1 fw-bold text-gray-800">
                <i class="fas fa-user-edit me-2 text-primary"></i>Edit Profile
            </h1>
            <p class="text-muted mb-0">Update your personal information and profile picture</p>
        </div>
        <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Profile
        </a>
    </div>

    <div class="row">
        <!-- Profile Picture Section -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="fas fa-camera me-2"></i>Profile Picture
                    </h6>
                </div>
                <div class="card-body text-center">
                    <div class="mb-4">
                        @if(auth()->user()->profile_picture)
                            <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" 
                                 alt="{{ auth()->user()->full_name }}" 
                                 class="profile-picture-lg mb-3"
                                 id="profilePicturePreview">
                        @else
                            <div class="profile-initials profile-initials-lg mb-3 mx-auto" id="profileInitials">
                                {{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}{{ strtoupper(substr(auth()->user()->last_name, 0, 1)) }}
                            </div>
                            <img src="" alt="Preview" class="profile-picture-lg mb-3 d-none" id="profilePicturePreview">
                        @endif
                    </div>

                    <form action="{{ route('profile.update-picture') }}" method="POST" enctype="multipart/form-data" id="profilePictureForm">
                        @csrf
                        @method('PATCH')
                        
                        <div class="mb-3">
                            <label for="profile_picture" class="btn btn-primary w-100">
                                <i class="fas fa-upload me-2"></i>Choose New Picture
                            </label>
                            <input type="file" 
                                   class="d-none" 
                                   id="profile_picture" 
                                   name="profile_picture" 
                                   accept="image/*"
                                   onchange="previewImage(event)">
                            <small class="text-muted d-block mt-2">
                                Maximum size: 2MB<br>
                                Formats: JPG, PNG, GIF
                            </small>
                        </div>

                        @if(auth()->user()->profile_picture)
                            <button type="button" class="btn btn-danger w-100 mb-2" onclick="removePicture()">
                                <i class="fas fa-trash me-2"></i>Remove Picture
                            </button>
                        @endif

                        <button type="submit" class="btn btn-success w-100" id="uploadBtn" style="display: none;">
                            <i class="fas fa-save me-2"></i>Upload Picture
                        </button>
                    </form>

                    <!-- Remove picture form -->
                    <form action="{{ route('profile.remove-picture') }}" method="POST" id="removePictureForm" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>

        <!-- Profile Information Section -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="fas fa-info-circle me-2"></i>Personal Information
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label fw-bold">
                                    First Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('first_name') is-invalid @enderror" 
                                       id="first_name" 
                                       name="first_name" 
                                       value="{{ old('first_name', auth()->user()->first_name) }}" 
                                       required>
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label fw-bold">
                                    Last Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('last_name') is-invalid @enderror" 
                                       id="last_name" 
                                       name="last_name" 
                                       value="{{ old('last_name', auth()->user()->last_name) }}" 
                                       required>
                                @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-bold">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', auth()->user()->email) }}" 
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-bold">
                                    Phone Number
                                </label>
                                <input type="tel" 
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" 
                                       name="phone" 
                                       value="{{ old('phone', auth()->user()->phone) }}"
                                       placeholder="+63 XXX XXX XXXX">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label fw-bold">
                                Address
                            </label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" 
                                      name="address" 
                                      rows="3"
                                      placeholder="Enter your complete address">{{ old('address', auth()->user()->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="date_of_birth" class="form-label fw-bold">
                                    Date of Birth
                                </label>
                                <input type="date" 
                                       class="form-control @error('date_of_birth') is-invalid @enderror" 
                                       id="date_of_birth" 
                                       name="date_of_birth" 
                                       value="{{ old('date_of_birth', auth()->user()->date_of_birth ? auth()->user()->date_of_birth->format('Y-m-d') : '') }}">
                                @error('date_of_birth')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="gender" class="form-label fw-bold">
                                    Gender
                                </label>
                                <select class="form-select @error('gender') is-invalid @enderror" 
                                        id="gender" 
                                        name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender', auth()->user()->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', auth()->user()->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', auth()->user()->gender) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('profile.show') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .profile-picture-lg, .profile-initials-lg {
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    .profile-picture-lg:hover, .profile-initials-lg:hover {
        transform: scale(1.05);
    }
    
    .form-label {
        color: #4a154b;
    }
    
    .card {
        border-radius: 15px;
        overflow: hidden;
    }
</style>
@endpush

@push('scripts')
<script>
// Preview image before upload
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        // Validate file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('File size must be less than 2MB');
            event.target.value = '';
            return;
        }

        // Validate file type
        const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            alert('Please select a valid image file (JPG, PNG, or GIF)');
            event.target.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('profilePicturePreview');
            const initials = document.getElementById('profileInitials');
            
            preview.src = e.target.result;
            preview.classList.remove('d-none');
            if (initials) {
                initials.classList.add('d-none');
            }
            
            document.getElementById('uploadBtn').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}

// Remove profile picture
function removePicture() {
    if (confirm('Are you sure you want to remove your profile picture?')) {
        document.getElementById('removePictureForm').submit();
    }
}

// Auto-submit profile picture form
document.getElementById('profilePictureForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('uploadBtn');
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Uploading...';
    submitBtn.disabled = true;
});
</script>
@endpush