// File: app/Policies/ReferralPolicy.php
// Create this with: php artisan make:policy ReferralPolicy --model=Referral

<?php

namespace App\Policies;

use App\Models\Referral;
use App\Models\User;

class ReferralPolicy
{
    /**
     * Determine if the user can view the referral
     */
    public function view(User $user, Referral $referral): bool
    {
        // Admins can view all
        if ($user->role === 'admin') {
            return true;
        }
        
        // Officials can view referrals they created or are assigned to
        if ($user->role === 'official') {
            return $referral->referred_by === $user->id;
        }
        
        return false;
    }

    /**
     * Determine if the user can update the referral
     */
    public function update(User $user, Referral $referral): bool
    {
        // Admins can update all
        if ($user->role === 'admin') {
            return true;
        }
        
        // Officials can update their own referrals
        if ($user->role === 'official') {
            return $referral->referred_by === $user->id;
        }
        
        return false;
    }

    /**
     * Determine if the user can delete the referral
     */
    public function delete(User $user, Referral $referral): bool
    {
        // Only admins can delete, and only pending referrals
        return $user->role === 'admin' && $referral->status === 'pending';
    }
}