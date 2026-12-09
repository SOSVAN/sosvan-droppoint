<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\DeliveryTypeController;
use App\Http\Controllers\DriverSettingsController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DropPointController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PushController;
use App\Http\Controllers\TranslationController;
use App\Http\Controllers\UnregisteredUserController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\Admin\DropPointManagementController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\BusinessSenderAuthController;
use App\Http\Controllers\BusinessDashboardController;
use App\Http\Controllers\PricingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

//Route::middleware('auth:api') {
//};

Route::group(['middleware' => ['jwtauth']], function () {
    Route::controller(DriverSettingsController::class)->group(function () {
        Route::prefix('driver-settings')->group(function () {
            Route::post('/{driver}/save', 'updateOrCreate');
            Route::get('/{driver}', 'getDriverSettings');
            Route::get('/{driver}/unpaid-amount', 'getDriverUnpaidAmount');
        });
    });

    // Business Sender protected routes
    Route::controller(BusinessSenderAuthController::class)->group(function () {
        Route::prefix('business-sender')->group(function () {
            Route::get('profile', 'profile');
            Route::get('check-access', 'checkAccess');
        });
    });


    Route::post('/push', [PushController::class, 'store'])->name('push');

    Route::controller(OrderController::class)->group(function () {
        Route::prefix('order')->group(function () {
            Route::post('/create', 'create');
            Route::get('/orders-by-driver-settings/{driver}', 'GetOrdersByDriverSettings');
            Route::get('/by-cities', 'getOrdersCountByCities');
            Route::get('/driver-advertisements', 'getDriverAdvertisements');
            Route::get('/{order}', 'show');
            Route::post('/driver/{driver}', 'getAllDriverOrders');
            Route::post('/additional-filter', 'appendAdditionalFilteredOrders');
            Route::post('/extend-reservation/{order}', 'extendReservation');
            Route::post('/update-status/{order}', 'updateOrderStatus');
            Route::post('/sender/{sender}', 'getAllSenderOrders');
            Route::post('/reserve/{driver}/{order}', 'reserveOrder');
            Route::post('/update/{order}', 'update');
            Route::post('/cancel-reservation/{order}/{driver}', 'cancelReservation');
            Route::post('/all-orders', 'getAllOrders');
            Route::post('/available-drivers/{order}', 'getAvailableDriversForOrder');
            Route::post('/complete-delivery-to-address', 'completeDeliveryToAddress')->middleware('throttle:30,1');
            Route::post('/complete-delivery-to-address-by-driver', 'completeDeliveryToAddressByDriver')->middleware('throttle:30,1');
            Route::post('/mark-udrop-as-delivered', 'markUdropAsDelivered');
        });
    });

    Route::controller(AuthController::class)->group(function () {
        Route::get('me', 'me');
        Route::post('logout', 'logout');
        Route::post('check-token', 'checkToken');
    });

    Route::controller(UserController::class)->group(function () {
        Route::prefix('user')->group(function () {
            Route::post('/update/{user}', 'update');
            Route::delete('/delete/{user}', 'deleteUser');
        });
    });

    Route::controller(DropPointController::class)->group(function () {
        Route::prefix('drop-point')->group(function () {
            Route::post('/receive-sender-order', 'receiveSenderOrder');
            Route::post('/pickup-shipments', 'getDriverPickupShipments');
            Route::post('/deliver-shipments', 'deliverShipments');
            Route::post('/complete-pickup', 'completePickup')->middleware('throttle:30,1');
            Route::post('/update-pickup-shipments', 'updateDriverPickupShipments');
            Route::get('/statistics', 'getStatistics');
        });
    });

    Route::controller(DeliveryTypeController::class)->group(function () {
        Route::prefix('delivery-type')->group(function () {
            Route::get('/', 'index');
        });
    });



    // Admin routes
    Route::controller(DropPointManagementController::class)->group(function () {
        Route::prefix('admin/drop-points')->group(function () {
            Route::get('/', 'index');
            Route::post('/{dropPoint}/update-status', 'updateStatus');
            Route::get('/city/{city}', 'getDropPointsByCity');
        });
    });
});

// Simple pricing route for sender
Route::get('/pricing/{type}/{category}', [PricingController::class, 'getSenderPricing']);

// Business sender pricing routes
Route::get('/business/pricing/{type}/{category}', [PricingController::class, 'getBusinessSenderPricing']);

Route::post('order/created-orders', [OrderController::class, 'getCreatedOrdersByOrderId']);
Route::post('/order/calculate/price', [OrderController::class, 'calculateOrderPrice']);
Route::post('/business/order/calculate/price', [OrderController::class, 'calculateBusinessOrderPrice']);

Route::controller(CityController::class)->group(function () {
    Route::get('/cities', 'getCities');
});

Route::controller(AuthController::class)->group(function () {
    Route::post('login', 'login');
    Route::post('register', 'register');
    Route::post('logout', 'logout');
    Route::post('refresh', 'refresh');
});

// Business Sender routes
Route::post('/business-sender/register', [BusinessSenderAuthController::class, 'register']);
Route::post('/business-sender/login', [BusinessSenderAuthController::class, 'login']);
Route::middleware(['auth:api'])->group(function () {
    Route::post('/business-sender/create-profile', [BusinessSenderAuthController::class, 'createProfile']);
});

// Business Dashboard Routes (Protected)
Route::middleware(['auth:api'])->group(function () {
    Route::get('/business/dashboard/stats', [BusinessDashboardController::class, 'getStats']);
    Route::get('/business/dashboard/orders', [BusinessDashboardController::class, 'getOrders']);
    Route::delete('/business/dashboard/orders/{orderId}', [BusinessDashboardController::class, 'deleteOrder']);
    Route::post('/business/dashboard/orders/{orderId}/hide', [BusinessDashboardController::class, 'hideOrderAdvertisement']);
    Route::post('/business/dashboard/orders/{orderId}/show', [BusinessDashboardController::class, 'showOrderAdvertisement']);
    Route::get('/business/dashboard/profile', [BusinessDashboardController::class, 'getProfile']);
    Route::post('/business/dashboard/profile/update', [BusinessDashboardController::class, 'updateProfile']);
    Route::get('/business/dashboard/verification-status', [BusinessDashboardController::class, 'getVerificationStatus']);
    Route::post('/business/courier-call', [BusinessDashboardController::class, 'callCourier']);
    Route::post('/business/driver-shipments', [BusinessDashboardController::class, 'getDriverShipments']);
    Route::post('/business/confirm-handover', [BusinessDashboardController::class, 'confirmHandover']);

    // Business Notifications Routes
    Route::post('/business/notifications/toggle', [BusinessDashboardController::class, 'toggleNotifications']);
    Route::get('/business/notifications/setting', [BusinessDashboardController::class, 'getNotificationsSetting']);

    // Business Invoices Routes
    Route::get('/business/invoices', [BusinessDashboardController::class, 'getInvoices']);
    Route::get('/business/invoices/{payment_ref}/export', [\App\Http\Controllers\InvoiceController::class, 'exportInvoice']);

    // Business Order Routes
    Route::get('/business/orders/draft', [\App\Http\Controllers\BusinessOrderDraftController::class, 'show']);
    Route::post('/business/orders/draft', [\App\Http\Controllers\BusinessOrderDraftController::class, 'upsert']);
    Route::delete('/business/orders/draft/{draftId}', [\App\Http\Controllers\BusinessOrderDraftController::class, 'destroy']);
    Route::post('/business/orders/telemetry', [\App\Http\Controllers\BusinessOrderDraftController::class, 'telemetry']);
    Route::post('/business/orders/create', [\App\Http\Controllers\BusinessOrderController::class, 'createOrder']);
    Route::post('/business/orders/admin-pay', [\App\Http\Controllers\BusinessOrderController::class, 'adminPay']);
    Route::get('/business/orders', [\App\Http\Controllers\BusinessOrderController::class, 'getOrders']);

    // Business Warehouse Routes
    Route::controller(\App\Http\Controllers\BusinessWarehouseController::class)->group(function () {
        Route::prefix('business-sender/warehouses')->group(function () {
            Route::get('/', 'index');
            Route::post('/', 'store');
            Route::get('/{id}', 'show');
            Route::put('/{id}', 'update');
            Route::delete('/{id}', 'destroy');
        });
    });
});

Route::get('account/verify/{token}', [AuthController::class, 'verifyAccount'])->name('user.verify');
Route::post('sendPasswordResetLink', [PasswordResetController::class, 'sendEmail']);
Route::post('resetPassword', [ChangePasswordController::class, 'passwordResetProcess']);

//unregistered user routes:
Route::controller(UnregisteredUserController::class)->group(function () {
    Route::prefix('unregistered-user')->group(function () {
        Route::post('create/order', 'createOrder');
    });
});

Route::controller(TranslationController::class)->group(function () {
    Route::get('/translations', 'getTranslations');
});

// Business contact form route
Route::post('/business/contact', [\App\Http\Controllers\BusinessController::class, 'submitContactForm']);

// FAQ routes (public)
Route::get('/faq', [\App\Http\Controllers\FaqController::class, 'index']);

Route::controller(OrderController::class)->group(function () {
    Route::prefix('order')->group(function () {
        Route::post('/payment/{order}', 'orderPayment');
    });
});

Route::controller(DropPointController::class)->group(function () {
    Route::prefix('drop-point')->group(function () {
        Route::post('/list/{city}/{type?}', 'getDropPointsByCity');
        Route::get('/all', 'getAllDropPoints');
    });
});

Route::post('payment/initiate', [PaymentController::class, 'initiatePayment']);
Route::post('business/payment/initiate', [PaymentController::class, 'initiateBusinessPayment'])->middleware('auth:api');
Route::get('payment/success', [PaymentController::class, 'paymentSuccess']);
Route::get('payment/cancel', [PaymentController::class, 'paymentCancel']);
Route::get('business/payment/success', [PaymentController::class, 'businessPaymentSuccess']);
Route::get('business/payment/cancel', [PaymentController::class, 'businessPaymentCancel']);
Route::post('payment/confirm', [PaymentController::class, 'confirmPayment']);
Route::post('business/payment/confirm', [PaymentController::class, 'confirmBusinessPayment']);
Route::post('paysera/redirect', [RedirectController::class, 'redirect']);
Route::post('business/paysera/redirect', [RedirectController::class, 'redirectBusiness'])->middleware('auth:api');
Route::post('paysera/callback', [RedirectController::class, 'callback']);
Route::post('paysera/callback/check', [RedirectController::class, 'callbackCheck']);


Route::group(['prefix' => 'droppoint', 'middleware' => [\App\Http\Middleware\SosvanMiddleware::class]], function () {
    Route::post('driver/create', [\App\Http\Controllers\Api\Sosvan\User\UserController::class, 'create']);
    Route::post('driver/create-without-hash', [\App\Http\Controllers\Api\Sosvan\User\UserController::class, 'createWithoutHash']);
    Route::post('driver/{email}/update', [\App\Http\Controllers\Api\Sosvan\User\UserController::class, 'updateDriverByEmail']);
    Route::post('driver/{email}/delete', [\App\Http\Controllers\Api\Sosvan\User\UserController::class, 'deleteDriverByEmail']);
    Route::post('driver/verify-email', [\App\Http\Controllers\Api\Sosvan\User\UserController::class, 'verifyEmail']);
});
