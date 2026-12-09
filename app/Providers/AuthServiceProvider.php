<?php

namespace App\Providers;

use App\Models\DropPoint;
use App\Models\Order;
use App\Models\DriverSetting;
use App\Models\User;
use App\Policies\DriverSettingsPolicy;
use App\Policies\DropPointPolicy;
use App\Policies\OrderPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Order::class => OrderPolicy::class,
        DriverSetting::class => DriverSettingsPolicy::class,
        User::class => UserPolicy::class,
        DropPoint::class => DropPointPolicy::class
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        Gate::before(function ($user) {
            return $user->hasRole('Admin') ? true : null;
        });

        //Order policy
        Gate::define('get-sender-deliveries', [OrderPolicy::class, 'getSenderDeliveries']);
        Gate::define('can-create-delivery', [OrderPolicy::class, 'create']);
        Gate::define('view-delivery', [OrderPolicy::class, 'view']);
        Gate::define('get-driver-orders', [OrderPolicy::class, 'getDriverOrders']);
        Gate::define('get-all-driver-orders', [OrderPolicy::class, 'getAllDriverOrders']);
        Gate::define('append-additional-filtered-orders', [OrderPolicy::class, 'appendAdditionalFilteredOrders']);
        Gate::define('extend-reservation', [OrderPolicy::class, 'extendReservation']);
        Gate::define('get-orders-count-by-cities', [OrderPolicy::class, 'getOrdersCountByCities']);
        Gate::define('update-order-status', [OrderPolicy::class, 'updateOrderStatus']);
        Gate::define('reserve-order', [OrderPolicy::class, 'reserveOrder']);
        Gate::define('update-order', [OrderPolicy::class, 'update']);
        Gate::define('cancel-order', [OrderPolicy::class, 'cancelOrder']);
        Gate::define('get-all-orders', [OrderPolicy::class, 'getAllOrders']);
        Gate::define('get-all-available-drivers', [OrderPolicy::class, 'getAllAvailableDrivers']);
        Gate::define('complete-delivery-to-address', [OrderPolicy::class, 'completeDeliveryToAddress']);
        Gate::define('complete-delivery-to-address-by-driver', [OrderPolicy::class, 'completeDeliveryToAddressByDriver']);
        Gate::define('markUdropAsDelivered', [OrderPolicy::class, 'markUdropAsDelivered']);

        //User policy
        Gate::define('update-user-profile', [UserPolicy::class, 'update']);
        Gate::define('delete-user', [UserPolicy::class, 'deleteUser']);

        //Drop point policy
        Gate::define('receive-sender-order', [DropPointPolicy::class, 'receiveSenderOrder']);
        Gate::define('complete-pickup', [DropPointPolicy::class, 'completePickup']);
        Gate::define('pickup-shipments', [DropPointPolicy::class, 'pickupShipments']);
        Gate::define('deliver-shipments', [DropPointPolicy::class, 'deliverShipments']);

        //Driver settings
        Gate::define('create-driver-settings', [DriverSettingsPolicy::class, 'create']);
        Gate::define('get-driver-settings', [DriverSettingsPolicy::class, 'getSettings']);

        Gate::define('manage-drop-points', function ($user) {
            return $user->email === 'sosvanltd@gmail.com';
        });
    }
}
