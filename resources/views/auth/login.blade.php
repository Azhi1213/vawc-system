
<!-- File: resources/views/auth/login.blade.php -->
@extends('layouts.auth')

@section('title', 'Login - VAWC Reporting System')

@section('content')
<div class="col-lg-6">
    <div class="auth-side">
        <div>
            <i class="fas fa-shield-alt mb-4" style="font-size: 4rem;"></i>
            <h2>Welcome Back</h2>
            <p>Your safety is our priority. Access the Violence Against Women and Children reporting system to continue helping our community.</p>
            <div class="mt-4">
                <p class="mb-1"><i class="fas fa-check-circle me-2"></i>Secure reporting system</p>
                <p class="mb-1"><i class="fas fa-check-circle me-2"></i>24/7 support available</p>
                <p class="mb-1"><i class="fas fa-check-circle me-2"></i>Confidential and protected</p>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-6">
    <div class="auth-form">
        <h3><i class="fas fa-sign-in-alt me-2"></i>Sign In</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf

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
                       autofocus
                       placeholder="Enter your email address">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">
                    <i class="fas fa-lock me-1"></i>Password
                </label>
                <div class="position-relative">
                    <input type="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           required 
                           autocomplete="current-password"
                           placeholder="Enter your password">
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

            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" 
                           type="checkbox" 
                           name="remember" 
                           id="remember" 
                           {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">
                        Remember me
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-sign-in-alt me-2"></i>Sign In
            </button>

            <div class="text-center mt-4">
                <p class="mb-0">Don't have an account? 
                    <a href="{{ route('register') }}" class="auth-link">Register here</a>
                </p>
                <p class="mt-2 mb-0">
                    <a href="{{ route('password.request') }}" class="auth-link">Forgot your password?</a>
                </p>
            </div>
        </form>

        <hr class="my-4">

        <div class="text-center">
            <p class="text-muted mb-0">
                <i class="fas fa-info-circle me-1"></i>
                Need help? Contact your barangay office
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
</script>
@endpush