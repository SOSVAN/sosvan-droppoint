<?php

namespace App\Policies;

use App\Models\DropPoint;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DropPointPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, DropPoint $dropPoint): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, DropPoint $dropPoint): bool
    {
        return true;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, DropPoint $dropPoint): bool
    {
        return true;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, DropPoint $dropPoint): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, DropPoint $dropPoint): bool
    {
        return false;
    }

    public function receiveSenderOrder(User $user): bool
    {
        if($user->hasRole('DropPoint')) {
            return true;
        }

        return false;
    }

    public function completePickup(User $user): bool
    {
        if($user->hasRole('DropPoint')) {
            return true;
        }

        if($user->hasRole('Driver')) {
            return true;
        }

        return false;
    }

    public function pickupShipments(User $user): bool
    {
        if($user->hasRole('DropPoint')) {
            return true;
        }

        return false;
    }

    public function deliverShipments(User $user): bool
    {
        if($user->hasRole('DropPoint')) {
            return true;
        }

        return false;
    }
}
