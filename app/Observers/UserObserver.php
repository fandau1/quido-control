<?php

namespace App\Observers;

use App\Models\User;

class UserObserver
{
    /**
     * Handle the User "updating" event.
     * Revoke all tokens when password is changed.
     */
    public function updating(User $user): void
    {
        // Check if password is being changed
        if ($user->isDirty('password')) {
            $user->tokens()->delete();
        }
    }
}

