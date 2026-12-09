<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\Sender;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class OrderPolicy
{
    use HandlesAuthorization;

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
    public function view(User $user, Order $delivery): bool
    {
        if ($user->hasRole('Sender') && $user->sender->id === $delivery->sender_id) {
            return true;
        }
        if ($user->hasRole('Admin') || $user->email === 'sosvanltd@gmail.com') {
            return true;
        }
        if ($user->hasRole('Driver') && $user->driver->id === $delivery->driver_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        if ($user->hasRole('Sender')) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Order $order): bool
    {
        return false;
    }

    public function getSenderDeliveries(User $user, Sender $sender): bool
    {
        if (!$user->hasRole('Sender')) {
            return false;
        }

        if ($user->sender->id === $sender->id) {
            return true;
        }

        return false;
    }


    public function getDriverOrders(User $user, Driver $driver): bool
    {

        if ($user->hasRole('Driver') && $user->driver->id === $driver->id) {
            return true;
        }

        return false;
    }

    public function getAllDriverOrders(User $user, Driver $driver): bool
    {

        if ($user->hasRole('Driver') && $user->driver->id === $driver->id) {
            return true;
        }

        return false;
    }

    public function appendAdditionalFilteredOrders(User $user): bool
    {
        if ($user->hasRole('Driver')) {
            return true;
        }

        return false;
    }

    public function extendReservation(User $user, Order $order): bool
    {
        if ($user->hasRole('Driver') && $user->driver->id === $order->driver_id) {
            return true;
        }

        return false;
    }

    public function getOrdersCountByCities(User $user): bool
    {

        if ($user->hasRole('Sender')) {
            return true;
        }

        if ($user->hasRole('Driver')) {
            return true;
        }

        return false;
    }

    public function reserveOrder(User $user, Driver $driver, Order $order): bool
    {
        if ($user->id === $driver->user_id && $order->status === Order::STATUS_READY_TO_PICK_UP) {
            return true;
        }

        return false;
    }
    public function cancelOrder(User $user, Driver $driver, Order $order): bool
    {
        if ($user->id === $driver->user_id && $order->status === Order::STATUS_RESERVED && $order->driver_id === $driver->id) {
            return true;
        }

        return false;
    }

    public function completeDeliveryToAddress(User $user): bool
    {
        
        if($user->hasRole('Driver')) {
            return true;
        }

        return false;
    }

    public function completeDeliveryToAddressByDriver(User $user): bool
    {
        if($user->hasRole('Driver')) {
            return true;
        }

        return false;
    }
    public function markUdropAsDelivered(User $user): bool
    {
        return $user->hasRole('Driver');
    }
    public function getAllOrders(): bool
    {
        return false;
    }

    public function getAllAvailableDrivers(): bool
    {
        return false;
    }
}
