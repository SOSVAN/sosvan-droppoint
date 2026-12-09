<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Create a new policy instance.
     */

    public function update(User $authUser, User $user): bool
    {
        // Allow admin to edit any user
        if ($authUser->email === 'sosvanltd@gmail.com') {
            return true;
        }

        // Allow users to edit themselves
        if ($authUser->id === $user->id) {
            return true;
        }

        return false;
    }

    public function deleteUser(User $authUser, User $user): bool
    {
        // Allow admin to delete any user
        if ($authUser->email === 'sosvanltd@gmail.com') {
            return true;
        }

        // Allow users to delete themselves
        if ($authUser->id === $user->id) {
            return true;
        }

        return false;
    }
}
