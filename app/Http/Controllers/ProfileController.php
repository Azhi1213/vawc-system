<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function show()
    {
        return view('profile.show', [
            'user' => auth()->user()
        ]);
    }

    /**
     * Show the form for editing the profile.
     */
    public function edit()
    {
        return view('profile.edit', [
            'user' => auth()->user()
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
        ]);

        $user->update($validated);

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
    }

    /**
     * Update the user's profile picture.
     */
    public function updatePicture(Request $request)
    {
        $user = auth()->user();

        // Check if cropped image data is provided
        if ($request->filled('cropped_image')) {
            // Handle base64 encoded cropped image
            $imageData = $request->input('cropped_image');
            
            // Remove data:image/jpeg;base64, part
            $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $imageData);
            $imageData = base64_decode($imageData);
            
            // Delete old profile picture if exists
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            
            // Generate unique filename
            $filename = 'profile-' . $user->id . '-' . time() . '.jpg';
            $path = 'profile-pictures/' . $filename;
            
            // Store the cropped image
            Storage::disk('public')->put($path, $imageData);
            
            // Update user profile picture path
            $user->update([
                'profile_picture' => $path
            ]);
            
            return redirect()->route('profile.edit')
                ->with('success', 'Profile picture updated successfully!');
        }
        
        // Fallback to regular file upload
        $request->validate([
            'profile_picture' => ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'], // 2MB max
        ]);

        // Delete old profile picture if exists
        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        // Store new profile picture
        $path = $request->file('profile_picture')->store('profile-pictures', 'public');

        // Update user profile picture path
        $user->update([
            'profile_picture' => $path
        ]);

        return redirect()->route('profile.edit')
            ->with('success', 'Profile picture updated successfully!');
    }

    /**
     * Remove the user's profile picture.
     */
    public function removePicture()
    {
        $user = auth()->user();

        if ($user->profile_picture) {
            // Delete the file from storage
            Storage::disk('public')->delete($user->profile_picture);

            // Update database
            $user->update([
                'profile_picture' => null
            ]);

            return redirect()->route('profile.edit')
                ->with('success', 'Profile picture removed successfully!');
        }

        return redirect()->route('profile.edit')
            ->with('error', 'No profile picture to remove.');
    }

    /**
     * Show the form for changing password.
     */
    public function changePasswordForm()
    {
        return view('profile.change-password');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = auth()->user();
        
        $user->update([
            'password' => Hash::make($validated['password'])
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Password changed successfully!');
    }
}
