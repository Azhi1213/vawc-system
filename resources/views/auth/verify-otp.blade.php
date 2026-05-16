<!-- File: resources/views/auth/verify-otp.blade.php -->
@extends('layouts.auth')

@section('title', 'Verify Code - VAWC Reporting System')

@section('content')
<div class="col-lg-6">
    <div class="auth-side">
        <div>
            <i class="fas fa-shield-check mb-4" style="font-size: 4rem;"></i>
            <h2>Two-Factor Authentication</h2>
            <p>We've sent a 6-digit verification code to your email address. Please enter it below to complete your login.</p>
            <div class="mt-4">
                <p class="mb-1"><i class="fas fa-check-circle me-2"></i>Enhanced security</p>
                <p class="mb-1"><i class="fas fa-check-circle me-2"></i>Protect your account</p>
                <p class="mb-1"><i class="fas fa-check-circle me-2"></i>Code expires in 10 minutes</p>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-6">
    <div class="auth-form">
        <h3><i class="fas fa-lock me-2"></i>Enter Verification Code</h3>

        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('otp.verify') }}" novalidate>
            @csrf

            <div class="mb-4">
                <label for="otp_code" class="form-label">
                    <i class="fas fa-key me-1"></i>Verification Code
                </label>
                <input type="text" 
                       class="form-control text-center @error('otp_code') is-invalid @enderror" 
                       id="otp_code" 
                       name="otp_code" 
                       required 
                       maxlength="6"
                       pattern="[0-9]{6}"
                       autocomplete="off"
                       autofocus
                       placeholder="000000"
                       style="font-size: 1.5rem; letter-spacing: 0.5rem; font-weight: 600;">
                @error('otp_code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted mt-2">
                    <i class="fas fa-info-circle me-1"></i>
                    Enter the 6-digit code sent to your email
                </small>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-check-circle me-2"></i>Verify & Login
            </button>

            <div class="text-center mt-4">
                <p class="mb-2">Didn't receive the code?</p>
                <form method="POST" action="{{ route('otp.resend') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-link auth-link" style="text-decoration: none; padding: 0;">
                        <i class="fas fa-redo me-1"></i>Resend Code
                    </button>
                </form>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="auth-link">
                    <i class="fas fa-arrow-left me-1"></i>Back to Login
                </a>
            </div>
        </form>

        <hr class="my-4">

        <div class="text-center">
            <p class="text-muted mb-0">
                <i class="fas fa-info-circle me-1"></i>
                Having trouble? Contact your barangay office
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-focus and format OTP input
    document.getElementById('otp_code').addEventListener('input', function(e) {
        // Only allow numbers
        this.value = this.value.replace(/[^0-9]/g, '');
        
        // Auto-submit when 6 digits are entered
        if (this.value.length === 6) {
            // Optional: Auto-submit the form
            // this.form.submit();
        }
    });

    // Prevent paste of non-numeric content
    document.getElementById('otp_code').addEventListener('paste', function(e) {
        e.preventDefault();
        const pastedText = (e.clipboardData || window.clipboardData).getData('text');
        const numericOnly = pastedText.replace(/[^0-9]/g, '').substring(0, 6);
        this.value = numericOnly;
    });
</script>
@endpush