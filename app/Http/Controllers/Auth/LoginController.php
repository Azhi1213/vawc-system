<?php
// File: app/Http/Controllers/Auth/LoginController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use App\Notifications\OTPNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class LoginController extends Controller
{
    protected $redirectTo = '/dashboard';

    public function __construct()
    {
        $this->middleware('guest', ['except' => 'logout']);
        $this->middleware('auth', ['only' => 'logout']);
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        // Check if user exists and password is correct
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->withInput($request->only('email'));
        }

        // Generate 6-digit OTP
        $otpCode = random_int(100000, 999999);

        // Store OTP in database
        $user->otp_code = $otpCode;
        $user->otp_expires_at = Carbon::now()->addMinutes(10);
        $user->otp_verified = false;
        $user->save();

        // Send OTP via email
        try {
            $user->notify(new OTPNotification($otpCode));
        } catch (\Exception $e) {
            return back()->withErrors([
                'email' => 'Failed to send verification code. Please try again.',
            ])->withInput($request->only('email'));
        }

        // Store user email in session for OTP verification
        session([
            'otp_user_email' => $user->email,
            'remember' => $request->has('remember')
        ]);

        return redirect()->route('otp.verify');
    }

    public function showOtpForm()
    {
        if (!session('otp_user_email')) {
            return redirect()->route('login');
        }

        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp_code' => 'required|numeric|digits:6',
        ]);

        $email = session('otp_user_email');
        if (!$email) {
            return redirect()->route('login')->withErrors([
                'otp_code' => 'Session expired. Please login again.',
            ]);
        }

        $user = User::where('email', $email)->first();

        // Check if OTP is valid and not expired
        if (
            !$user ||
            $user->otp_code != $request->otp_code ||
            Carbon::now()->greaterThan($user->otp_expires_at)
        ) {
            return back()->withErrors([
                'otp_code' => 'Invalid or expired verification code.',
            ]);
        }

        // Mark OTP as verified
        $user->otp_verified = true;
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->save();

        // Log the user in
        Auth::login($user, session('remember', false));

        ActivityLog::logActivity('User logged in');

        // Clear session
        session()->forget(['otp_user_email', 'remember']);

        // Role-based redirection
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isBarangayOfficial()) {
            return redirect()->route('official.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }

    public function resendOtp()
    {
        $email = session('otp_user_email');
        if (!$email) {
            return redirect()->route('login')->withErrors([
                'otp_code' => 'Session expired. Please login again.',
            ]);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('login');
        }

        // Generate new OTP
        $otpCode = random_int(100000, 999999);

        $user->otp_code = $otpCode;
        $user->otp_expires_at = Carbon::now()->addMinutes(10);
        $user->save();

        // Send new OTP
        try {
            $user->notify(new OTPNotification($otpCode));
            return back()->with('success', 'A new verification code has been sent to your email.');
        } catch (\Exception $e) {
            return back()->withErrors([
                'otp_code' => 'Failed to send verification code. Please try again.',
            ]);
        }
    }

    public function logout(Request $request)
    {
        ActivityLog::logActivity('User logged out');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
