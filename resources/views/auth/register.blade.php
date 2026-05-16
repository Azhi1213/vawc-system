<!-- File: resources/views/auth/register.blade.php -->
@extends('layouts.auth')

@section('title', 'Register - VAWC Reporting System')

@section('content')
<div class="col-lg-6">
    <div class="auth-side">
        <div>
            <i class="fas fa-user-plus mb-4" style="font-size: 4rem;"></i>
            <h2>Join Our Community</h2>
            <p>Register to access the Violence Against Women and Children reporting system. Help us create a safer community for everyone.</p>
            <div class="mt-4">
                <p class="mb-1"><i class="fas fa-shield-alt me-2"></i>Protected information</p>
                <p class="mb-1"><i class="fas fa-users me-2"></i>Community support</p>
                <p class="mb-1"><i class="fas fa-heart me-2"></i>Making a difference</p>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-6">
    <div class="auth-form">
        <h3><i class="fas fa-user-plus me-2"></i>Create Account</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                Please correct the errors below:
                <ul class="mt-2 mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="first_name" class="form-label">
                            <i class="fas fa-user me-1"></i>First Name
                        </label>
                        <input type="text" 
                               class="form-control @error('first_name') is-invalid @enderror" 
                               id="first_name" 
                               name="first_name" 
                               value="{{ old('first_name') }}" 
                               required 
                               autocomplete="given-name"
                               placeholder="First name">
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="last_name" class="form-label">
                            <i class="fas fa-user me-1"></i>Last Name
                        </label>
                        <input type="text" 
                               class="form-control @error('last_name') is-invalid @enderror" 
                               id="last_name" 
                               name="last_name" 
                               value="{{ old('last_name') }}" 
                               required 
                               autocomplete="family-name"
                               placeholder="Last name">
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope me-1"></i>Email Address
                </label>
                <input type="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autocomplete="email"
                       placeholder="Enter your email address">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">
                    <i class="fas fa-phone me-1"></i>Phone Number (Optional)
                </label>
                <input type="tel" 
                       class="form-control @error('phone') is-invalid @enderror" 
                       id="phone" 
                       name="phone" 
                       value="{{ old('phone') }}" 
                       autocomplete="tel"
                       placeholder="Enter your phone number">
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">
                    <i class="fas fa-map-marker-alt me-1"></i>Address
                </label>
                <textarea class="form-control @error('address') is-invalid @enderror" 
                          id="address" 
                          name="address" 
                          rows="3" 
                          required 
                          autocomplete="address"
                          placeholder="Enter your complete address">{{ old('address') }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-user-tag me-1"></i>Account Type
                </label>
                <div class="role-selection">
                    <div class="role-option {{ old('role') == 'resident' ? 'selected' : '' }}">
                        <input type="radio" name="role" value="resident" id="role_resident" {{ old('role', 'resident') == 'resident' ? 'checked' : '' }} required>
                        <label for="role_resident" class="mb-0">
                            <div class="fw-bold">Resident</div>
                            <small class="text-muted">Report incidents and track your cases</small>
                        </label>
                    </div>
                    <div class="role-option {{ old('role') == 'barangay_official' ? 'selected' : '' }}">
                        <input type="radio" name="role" value="barangay_official" id="role_official" {{ old('role') == 'barangay_official' ? 'checked' : '' }}>
                        <label for="role_official" class="mb-0">
                            <div class="fw-bold">Barangay Official</div>
                            <small class="text-muted">Manage cases, issue BPOs, and handle referrals</small>
                        </label>
                    </div>
                </div>
                @error('role')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock me-1"></i>Password
                        </label>
                        <div class="position-relative">
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   required 
                                   autocomplete="new-password"
                                   placeholder="Enter password"
                                   minlength="8">
                            <button type="button" 
                                    class="btn btn-link position-absolute end-0 top-50 translate-middle-y pe-3" 
                                    onclick="togglePassword('password')"
                                    style="border: none; background: none; color: #6c757d;">
                                <i class="fas fa-eye" id="password-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">
                            <i class="fas fa-lock me-1"></i>Confirm Password
                        </label>
                        <div class="position-relative">
                            <input type="password" 
                                   class="form-control" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   required 
                                   autocomplete="new-password"
                                   placeholder="Confirm password"
                                   minlength="8">
                            <button type="button" 
                                    class="btn btn-link position-absolute end-0 top-50 translate-middle-y pe-3" 
                                    onclick="togglePassword('password_confirmation')"
                                    style="border: none; background: none; color: #6c757d;">
                                <i class="fas fa-eye" id="password_confirmation-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" 
                           type="checkbox" 
                           id="terms" 
                           required>
                    <label class="form-check-label" for="terms">
                        I agree to the <a href="#" class="auth-link">Terms of Service</a> and <a href="#" class="auth-link">Privacy Policy</a>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-user-plus me-2"></i>Create Account
            </button>

            <div class="text-center mt-4">
                <p class="mb-0">Already have an account? 
                    <a href="{{ route('login') }}" class="auth-link">Sign in here</a>
                </p>
            </div>
        </form>

        <hr class="my-4">

        <div class="text-center">
            <p class="text-muted mb-0">
                <i class="fas fa-info-circle me-1"></i>
                Need help with registration? Contact your barangay office
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const eye = document.getElementById(fieldId + '-eye');
        
        if (field.type === 'password') {
            field.type = 'text';
            eye.classList.remove('fa-eye');
            eye.classList.add('fa-eye-slash');
        } else {
            field.type = 'password';
            eye.classList.remove('fa-eye-slash');
            eye.classList.add('fa-eye');
        }
    }

    // Password strength indicator
    $(document).ready(function() {
        $('#password').on('input', function() {
            const password = $(this).val();
            const strength = checkPasswordStrength(password);
            updatePasswordStrength(strength);
        });

        // Password confirmation validation
        $('#password_confirmation').on('input', function() {
            const password = $('#password').val();
            const confirmation = $(this).val();
            
            if (confirmation !== password && confirmation.length > 0) {
                $(this).addClass('is-invalid');
                if (!$(this).next('.invalid-feedback').length) {
                    $(this).after('<div class="invalid-feedback">Passwords do not match</div>');
                }
            } else {
                $(this).removeClass('is-invalid');
                $(this).next('.invalid-feedback').remove();
            }
        });
    });

    function checkPasswordStrength(password) {
        let strength = 0;
        if (password.length >= 8) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        return strength;
    }

    function updatePasswordStrength(strength) {
        // Optional: Add password strength indicator
    }
</script>
@endpush