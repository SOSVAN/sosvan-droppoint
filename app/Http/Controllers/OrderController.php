<?php

namespace App\Http\Controllers;

use App\Events\OrderPaymentEvent;
use App\Http\Requests\CalculatePriceRequest;
use App\Http\Requests\Order\CreateRequest;
use App\Http\Requests\Order\AppendAdditionalFilterRequest;
use App\Http\Requests\Order\GetAllDriverOrdersRequest;
use App\Http\Requests\Order\GetAllOrdersRequest;
use App\Http\Requests\Order\GetAllSenderOrdersRequest;
use App\Http\Requests\Order\UpdateOrderStatusRequest;
use App\Http\Requests\Order\UpdateRequest;
use App\Http\Resources\Order\DriverOrderResource;
use App\Http\Resources\User\UserResource;
use App\Models\Sender;
use App\Models\Driver;
use App\Models\User;
use App\Models\DeliveryType;
use App\Models\OrderDetails;
use App\Notifications\PushDemo;
use App\Services\Order\CancelReservationService;
use App\Services\Order\CreateOrderService;
use App\Services\Order\GetAllAvailableDriversForOrderService;
use App\Services\Order\GetAllDriverOrdersService;
use App\Services\Order\GetAllSenderOrdersService;
use App\Services\Order\GetAllOrdersService;
use App\Services\Order\Update;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Order;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Log;
use Stripe\Service\Climate\OrderService;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use App\Http\Resources\Order\OrderResource;
use App\Services\Order\GetOrdersBySettingsService;
use App\Services\Order\GetOrdersWithAdditionalFilterService;
use App\Services\Order\ExtendReservationService;
use App\Services\Order\UpdateOrderStatusService;
use App\Services\Order\GetCityOrdersCountService;
use App\Http\Resources\City\CityResource;
use App\Services\Order\ReserveOrderService;
use App\Http\Requests\Order\CompleteDeliveryToAddressRequest;
use App\Http\Requests\Order\GetAllOrdersByOrderIdRequest;
use App\Services\Order\CompleteDeliveryToAddressService;
use App\Services\Order\CompleteDeliveryToAddressByDriverService;
use App\Http\Requests\Order\CompleteDeliveryToAddressByDriverRequest;
use App\Services\Order\MarkUdropAsDeliveredService;
use App\Http\Requests\Order\MarkUdropAsDeliveredRequest;
use Illuminate\Support\Facades\Gate;
use App\Services\Order\GetAllOrdersByOrderIdService;


class OrderController extends Controller
{
    public function calculateOrderPrice(CalculatePriceRequest $request, CreateOrderService $orderService): JsonResponse
    {
        try {
            // Create mock order data for price calculation
            $orderData = [
                OrderDetails::COL_ORDER_WEIGHT => $request->weight,
                'pickup_type' => 'drop_point',
                'delivery_type' => $request->delivery_type
            ];
            
            $delivery = DeliveryType::whereName($request->delivery_type)->first();
            $routeType = $orderService->determineRouteType($orderData, $delivery);
            $price = $orderService->calculatePrice($orderData, $routeType, false);
            
            return response()->json([
                'price' => $price
            ]);
        } catch (\Exception $exception) {
            return response()->json(array(
                'status' => 'error',
                'message' => $exception->getMessage()
            ));
        }
    }

    public function calculateBusinessOrderPrice(CalculatePriceRequest $request, CreateOrderService $orderService): JsonResponse
    {
        try {
            // Create mock order data for business price calculation
            $orderData = [
                OrderDetails::COL_ORDER_WEIGHT => $request->weight,
                'pickup_type' => $request->pickup_type ?? 'drop_point',
                'delivery_type' => $request->delivery_type,
                'droppoint_type' => $request->droppoint_type ?? null,
                'udrop_size' => $request->udrop_size ?? null
            ];
            
            // For udrop, we need to use 'drop_point' delivery type for route determination
            $deliveryTypeForRoute = $request->delivery_type === 'udrop' ? 'drop_point' : $request->delivery_type;
            $delivery = DeliveryType::whereName($deliveryTypeForRoute)->first();
            $routeType = $orderService->determineRouteType($orderData, $delivery);
            $isUdropOrder = isset($orderData['droppoint_type']) && $orderData['droppoint_type'] === 'udrop';
            $price = $orderService->calculateBusinessPrice($orderData, $routeType, $isUdropOrder);
            
            return response()->json([
                'price' => $price
            ]);
        } catch (\Exception $exception) {
            return response()->json(array(
                'status' => 'error',
                'message' => $exception->getMessage()
            ));
        }
    }

    /**
     * @OA\Post(
     *      path="/api/order/create",
     *      operationId="create",
     *      tags={"Orders"},
     *      summary="Create new order",
     *      description="Create new order",
     *     @OA\Parameter(
     *           name="pickup_city_id",
     *           description="Pickup city id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer"
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="delivery_city_id",
     *           description="Order city id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer"
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="price",
     *           description="Order price",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="number",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="delivery_type_id",
     *           description="Order type id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="pickup_id",
     *           description="pickup drop point id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="drop_off_id",
     *           description="drop off drop point id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="recipient_phone",
     *           description="recipient phone",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="number",
     *           )
     *       ),
     *     @OA\Parameter(
     *            name="order_weight",
     *            description="order weight",
     *            required=true,
     *            in="path",
     *            @OA\Schema(
     *                type="integer",
     *            )
     *        ),
     *      @OA\Parameter(
     *            name="item_price",
     *            description="item price",
     *            required=true,
     *            in="path",
     *            @OA\Schema(
     *                type="number",
     *            )
     *        ),
     *      @OA\Parameter(
     *            name="order_description",
     *            description="order description",
     *            required=true,
     *            in="path",
     *            @OA\Schema(
     *                type="string",
     *            )
     *        ),
     *      @OA\Parameter(
     *            name="order_type",
     *            description="order type",
     *            required=true,
     *            in="path",
     *            @OA\Schema(
     *                type="string",
     *            )
     *        ),
     *      @OA\Response(
     *          response=200,
     *          description="Success"
     *          )
     *       ),
     *     )
     */
    public function create(CreateRequest $request, CreateOrderService $createOrderService): JsonResponse
    {
        if (Gate::allows('can-create-delivery')) {
            try {
                  $ordersIds = $createOrderService->handle($request->all()['data']);
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, 400);
            }

            return response()->json(['success' => true, 'ids' => $ordersIds]);
        }

        return response()->json(['message' => 'You do not have permission to create order.'], 403);
    }

    /**
     * @OA\Get(
     *      path="/api/order/",
     *      operationId="index",
     *      tags={"Orders"},
     *      summary="Get orders",
     *      description="Get orders all for admin, by settings for driver",
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *       )
     *     )
     * @throws BadRequestException
     */
    public function GetOrdersByDriverSettings(
        Driver                     $driver,
        GetOrdersBySettingsService $getOrdersBySettingsService
    ): AnonymousResourceCollection|JsonResponse
    {
        if (Gate::allows('get-driver-orders', $driver)) {
            try {
                $orders = $getOrdersBySettingsService->handle($driver->id);
                
                \Log::info('GetOrdersByDriverSettings: Orders retrieved successfully', [
                    'driver_id' => $driver->id,
                    'orders_count' => $orders->count(),
                    'order_ids' => $orders->pluck('id')->toArray()
                ]);
                
            } catch (BadRequestException $e) {
                \Log::error('GetOrdersByDriverSettings: BadRequestException', [
                    'driver_id' => $driver->id,
                    'error_message' => $e->getMessage(),
                    'error_code' => $e->getCode()
                ]);

                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, status: 400);
            }
            return DriverOrderResource::collection($orders);
        }

        return response()->json(['message' => 'You do not have permission to view the orders.'], 403);
    }

    /**
     * @OA\Get(
     *      path="/api/order/{orderId}",
     *      operationId="show",
     *      tags={"Orders"},
     *      summary="Get order by id",
     *      description="Get order by id",
     *      @OA\Parameter(
     *              name="id",
     *              description="order id",
     *              required=true,
     *              in="query",
     *              @OA\Schema(
     *                  type="integer"
     *              )
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *       )
     *     )
     * @throws BadRequestException
     */

    public function show(Order $order): JsonResponse|OrderResource
    {
        if (Gate::allows('view-delivery', $order)) {
            try {
                return new OrderResource($order);
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, status: 400);
            }
        }

        return response()->json(['message' => 'You do not have permission to view the order.'], 403);
    }

    /**
     * Get driver advertisements with optional filtering (view-only, doesn't change driver settings)
     */
    public function getDriverAdvertisements(Request $request): AnonymousResourceCollection|JsonResponse
    {
        $driver = auth()->user()->driver;
        
        if (!$driver) {
            return response()->json(['message' => 'Driver not found'], 404);
        }
        
        if (Gate::allows('get-driver-orders', $driver)) {
            try {
                // Get filter parameters from query
                $pickupCityId = $request->query('pickupCity');
                $deliveryCityId = $request->query('deliveryCity');
                $pickupType = $request->query('pickupType');
                $deliveryType = $request->query('deliveryType');
                
                // Get city names from IDs for office/address filtering
                $pickupCityName = $pickupCityId ? \App\Models\City::find($pickupCityId)?->name : null;
                $deliveryCityName = $deliveryCityId ? \App\Models\City::find($deliveryCityId)?->name : null;
                
                // Start with available orders
                $query = Order::query()
                    ->where('status', Order::STATUS_READY_TO_PICK_UP)
                    ->whereNull('driver_id')
                    ->with(['pickupCity', 'deliveryCity', 'deliveryType', 'dropOffDropPoint', 'orderDetails', 'orderReservationLog'])
                    // Filter out orders that this driver has cancelled
                    ->where(function ($q) use ($driver) {
                        $q->whereHas('orderReservationLog', function ($subQ) use ($driver) {
                            $subQ->where('driver_id', $driver->id)
                                ->where('status', '!=', 'cancelled');
                        })
                        ->orWhereDoesntHave('orderReservationLog', function ($subQ) use ($driver) {
                            $subQ->where('driver_id', $driver->id);
                        });
                    });

                // Apply pickup city filter (supports both droppoint and office)
                if ($pickupCityId) {
                    $query->where(function($q) use ($pickupCityId, $pickupCityName) {
                        // Match by city ID (for droppoint pickups)
                        $q->where('pickup_city_id', $pickupCityId);
                        
                        // Match by city name (for office pickups)
                        if ($pickupCityName) {
                            $q->orWhere('pickup_address_city', 'LIKE', $pickupCityName);
                        }
                    });
                }

                // Apply delivery city filter (supports both droppoint and address)
                if ($deliveryCityId) {
                    $query->where(function($q) use ($deliveryCityId, $deliveryCityName) {
                        // Match by city ID (for droppoint deliveries)
                        $q->where('delivery_city_id', $deliveryCityId);
                        
                        // Match by city name (for address deliveries)
                        if ($deliveryCityName) {
                            $q->orWhere('drop_off_address_city', 'LIKE', $deliveryCityName);
                        }
                    });
                }

                // Apply pickup type filter
                if ($pickupType) {
                    $query->where('pickup_type', $pickupType);
                }

                // Apply delivery type filter
                if ($deliveryType) {
                    if ($deliveryType === 'drop_point') {
                        $query->where('delivery_type_id', 1)
                              ->whereHas('dropOffDropPoint', function($q) {
                                  $q->where('type', 'drop_point');
                              });
                    } elseif ($deliveryType === 'udrop') {
                        $query->where('delivery_type_id', 1)
                              ->whereHas('dropOffDropPoint', function($q) {
                                  $q->where('type', 'udrop');
                              });
                    } elseif ($deliveryType === 'address') {
                        $query->where('delivery_type_id', 2);
                    }
                }

                $orders = $query->orderBy('updated_at', 'DESC')->get();

                \Log::info('GetDriverAdvertisements: Orders retrieved successfully', [
                    'driver_id' => $driver->id,
                    'filters' => [
                        'pickupCityId' => $pickupCityId,
                        'pickupCityName' => $pickupCityName,
                        'deliveryCityId' => $deliveryCityId,
                        'deliveryCityName' => $deliveryCityName,
                        'pickupType' => $pickupType,
                        'deliveryType' => $deliveryType
                    ],
                    'orders_count' => $orders->count()
                ]);

                return DriverOrderResource::collection($orders);

            } catch (BadRequestException $e) {
                \Log::error('GetDriverAdvertisements: BadRequestException', [
                    'driver_id' => $driver->id,
                    'error_message' => $e->getMessage(),
                    'error_code' => $e->getCode()
                ]);

                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];
                return response()->json($response, status: 400);
            }
        }

        return response()->json(['message' => 'You do not have permission to view advertisements.'], 403);
    }

    /**
     * @OA\Get(
     *      path="/api/order/driver/{driverId}",
     *      operationId="getAllDriverOrders",
     *      tags={"Orders"},
     *      summary="Get all driver orders",
     *      description="Get all driver orders",
     *      @OA\Parameter(
     *              name="id",
     *              description="driver id",
     *              required=true,
     *              in="query",
     *              @OA\Schema(
     *                  type="integer"
     *              )
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *       )
     *     )
     * @throws BadRequestException
     */

    public function getAllDriverOrders(GetAllDriverOrdersRequest $request, Driver $driver, GetAllDriverOrdersService $service): AnonymousResourceCollection|JsonResponse
    {
        if (Gate::allows('get-all-driver-orders', $driver)) {
            try {
                $filter = $request->input('filter') ? $request->input('filter') : [];
                $statuses = isset($filter['statuses']) ? $filter['statuses'] : null;
                
                // Remove statuses from filter to avoid duplication
                if (isset($filter['statuses'])) {
                    unset($filter['statuses']);
                }
                
                $orders = $service->handle(
                    $driver->id, 
                    !empty($filter) ? $filter : null,
                    $statuses
                );
                return DriverOrderResource::collection($orders);
            } catch (BadRequestException $e) {
                Log::info($e->getMessage());
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, status: 400);
            }
        }

        return response()->json(['message' => 'You do not have permission to view the orders.'], 403);
    }

    /**
     * @OA\Post(
     *      path="/api/order/additional-filter",
     *      operationId="appendAdditionalFilteredOrders",
     *      tags={"Orders"},
     *      summary="Append orders with additional filter",
     *      description="Append orders with additional filter",
     *     @OA\Parameter(
     *           name="pickup_cities_ids",
     *           description="Pickup cities ids",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="array",
     *              @OA\Items (type="integer")
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="delivery_cities_ids",
     *           description="Order cities ids",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="array",
     *         @OA\Items(type="integer")
     *      )
     *       ),
     *     @OA\Parameter(
     *           name="driver_id",
     *           description="Driver id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer"
     *           )
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success"
     *          )
     *       )
     *     )
     * @throws BadRequestException
     */
    public function appendAdditionalFilteredOrders(
        AppendAdditionalFilterRequest        $request,
        GetOrdersWithAdditionalFilterService $getOrdersWithAdditionalFilterService
    ): AnonymousResourceCollection|JsonResponse
    {
        if (Gate::allows('append-additional-filtered-orders')) {
            try {
                $orders = $getOrdersWithAdditionalFilterService->handle($request);
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, status: 400);
            }

            return OrderResource::collection($orders);
        }

        return response()->json(['message' => 'You do not have permission to view the orders.'], 403);
    }

    /**
     * @OA\Post(
     *      path="/api/order/extend-reservation",
     *      operationId="extendReservation",
     *      tags={"Orders"},
     *      summary="Extend reservation",
     *      description="Extend reservation",
     *     @OA\Parameter(
     *           name="id",
     *           description="Order id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer"
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="reservation_extension",
     *           description="Reservation extension",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer"
     *           )
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success"
     *          )
     *       ),
     *     )
     * @throws BadRequestException
     */
    public function extendReservation(
        Order                    $order,
        ExtendReservationService $extendReservationService
    ): JsonResponse
    {
        if (Gate::allows('extend-reservation', $order)) {
            try {
                $extendReservationService->handle($order);
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, status: 400);
            }

            return response()->json([
                'success' => 'true']);
        }

        return response()->json(['message' => 'You do not have permission to edit the order.'], 403);
    }

    /**
     * @OA\Post(
     *      path="/api/order/update-status",
     *      operationId="updateOrderStatus",
     *      tags={"Orders"},
     *      summary="Update order status",
     *      description="Update order status",
     *     @OA\Parameter(
     *           name="id",
     *           description="Order id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer"
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="driver_id",
     *           description="Driver id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer"
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="status",
     *           description="Status ",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="string",
     *           )
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success"
     *          )
     *       ),
     *     )
     * @throws BadRequestException
     */
    //TODO: purpose of this route???
    public function updateOrderStatus(
        UpdateOrderStatusRequest $request,
        Order                    $order,
        UpdateOrderStatusService $updateOrderStatusService
    ): JsonResponse
    {
        if (Gate::allows('update', $order)) {
            try {
                $updateOrderStatusService->handle($request, $order);
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, status: 400);
            }

            return response()->json(['success' => 'true']);
        }

        return response()->json(['message' => 'You do not have permission to edit the order.'], 403);
    }

    /**
     * @OA\Get(
     *      path="/api/order/by-cities",
     *      operationId="getOrdersCountByCities",
     *      tags={"Orders"},
     *      summary="Get orders count grouped by city",
     *      description="Get orders count grouped by city",
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *       )
     *     )
     * @throws BadRequestException
     */
    public function getOrdersCountByCities(
        GetCityOrdersCountService $getCityOrdersCountService
    ): JsonResponse|AnonymousResourceCollection {
        if (Gate::allows('get-orders-count-by-cities')) {
            try {
                $citiesWithOrdersCount = $getCityOrdersCountService->handle();
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, status: 400);
            }

            return CityResource::collection($citiesWithOrdersCount);
        }

        return response()->json(['message' => 'You do not have permission to view the orders.'], 403);
    }

    /**
     * @OA\Post(
     *      path="/api/order/sender/{sender_id}",
     *      operationId="getAllSenderOrders",
     *      tags={"Orders"},
     *      summary="Get all sender orders",
     *      description="Get all sender orders",
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *       )
     *     )
     * @throws BadRequestException
     */
    public function getAllSenderOrders(GetAllSenderOrdersRequest $request, Sender $sender, GetAllSenderOrdersService $service): JsonResponse|AnonymousResourceCollection
    {
        if (Gate::allows('get-sender-deliveries', $sender)) {
            try {
                $orders = $service->handle($sender->id, $request->input('filter') ? $request->input('filter') : null);
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, status: 400);
            }

            return OrderResource::collection($orders);
        }

        return response()->json(['message' => 'You do not have permission to view the orders.'], 403);
    }

    /**
     * @OA\Post(
     *      path="/api/order/reserve/{driver_id}/{order_id}",
     *      operationId="reserveOrder",
     *      tags={"Orders"},
     *      summary="Reserve order",
     *      description="Reserve order",
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *       )
     *     )
     * @throws BadRequestException
     */
    public function reserveOrder(Driver $driver, Order $order, ReserveOrderService $reserveOrderService): JsonResponse
    {
        if (Gate::allows('reserve-order', [$driver, $order])) {
            try {
                $reserveOrderService->handle($driver, $order);
                return response()->json([
                        'success' => true,
                        'message' => 'Sėkmingai rezervuota',
                    ]);
            } catch (\Exception $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ]);
            }
        }

        return response()->json(['message' => 'You do not have permission to reserve order.'], 403);
    }

    /**
     * @OA\Post(
     *      path="/api/order/payment/{order_id}",
     *      operationId="orderPayment",
     *      tags={"Orders"},
     *      summary="Order payment callback api",
     *      description="Order payment callback api",
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *       )
     *     )
     * @throws BadRequestException
     */
    public function orderPayment(Order $order): JsonResponse
    {
        try {
            OrderPaymentEvent::dispatch($order);
        } catch (BadRequestException $e) {
            $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

            return response()->json($response, status: 400);
        }

        return response()->json(['success' => 'true']);
    }

    /**
     * @OA\Post(
     *      path="/api/order/update/{id}",
     *      operationId="update",
     *      tags={"Orders"},
     *      summary="Update order",
     *      description="Update order",
     *     @OA\Parameter(
     *           name="pickup_city_id",
     *           description="Pickup city id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer"
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="delivery_city_id",
     *           description="Order city id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer"
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="price",
     *           description="Order price",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="number",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="delivery_type_id",
     *           description="Order type id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="pickup_id",
     *           description="pickup drop point id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="drop_off_id",
     *           description="drop off drop point id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="recipient_phone",
     *           description="recipient phone",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="number",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="order_weight",
     *           description="order weight",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="item_price",
     *           description="item price",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="number",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="order_description",
     *           description="order description",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="string",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="order_type",
     *           description="order type",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="string",
     *           )
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success"
     *          )
     *       ),
     *     )
     */
    public function update(UpdateRequest $request, Order $order, Update $updateOrderService): JsonResponse
    {
        if (Gate::allows('update-order')) {
            try {
                $updateOrderService->handle($request, $order);
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, status: 400);
            }

            return response()->json(['success' => 'true']);
        }

        return response()->json(['message' => 'You do not have permission to reserve order.'], 403);
    }

    //TODO: ADD SWAGGER
    public function cancelReservation(
        Order $order,
        Driver $driver,
        CancelReservationService $reservationService
    )
    {
        if (Gate::allows('cancel-order', [$driver, $order])) {
            try {
                $reservationService->handle($order);
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, status: 400);
            }

            return response()->json(['success' => 'true']);
        }

        return response()->json(['message' => 'You do not have permission to reserve order.'], 403);
    }

    public function getAllOrders(GetAllOrdersRequest $request,GetAllOrdersService $service): JsonResponse|AnonymousResourceCollection
    {
        if (Gate::allows('get-all-orders')) {
            try {
                $orders = $service->handle($request->input('filter') ? $request->input('filter') : null);
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, status: 400);
            }

            return OrderResource::collection($orders);
        }

        return response()->json(['message' => 'You do not have permission to fetch orders.'], 403);
    }

    public function getAvailableDriversForOrder(Order $order, GetAllAvailableDriversForOrderService $service)
    {
        if (Gate::allows('get-all-available-drivers')) {
            try {
               $availableDrivers = $service->handle($order);
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, status: 400);
            }

           return UserResource::collection($availableDrivers);
        }

        return response()->json(['message' => 'You do not have permission to fetch drivers.'], 403);
    }
    ///Nauja funkcija
     /**
     * @OA\Post(
     *      path="/api/order/complete-delivery-to-address",
     *      operationId="completeDeliveryToAddress",
     *      tags={"Order"},
     *      summary="Recipient receives a shipment",
     *      description="Recipient receives a shipment",
     *     @OA\Parameter(
     *           name="recipient_code",
     *           description="recipient_code",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="string"
     *           )
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success"
     *          )
     *       ),
     *     )
     */
    public function completeDeliveryToAddress(
        CompleteDeliveryToAddressRequest $request,
        CompleteDeliveryToAddressService $completeDeliveryToAddressService): JsonResponse
    {
        if (Gate::allows('complete-delivery-to-address')) {
            try {
                $completeDeliveryToAddressService->handle($request->input('recipient_code'));
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, 400);
            }

            return response()->json(['success' => true]);
        }

        return response()->json(['message' => 'You do not have permission to complete the orders.'], 403);
    }

    /**
     * @OA\Post(
     *      path="/api/order/complete-delivery-to-address-by-driver",
     *      operationId="completeDeliveryToAddressByDriver",
     *      tags={"Order"},
     *      summary="Driver completes delivery to address",
     *      description="Driver completes delivery to address by entering recipient code",
     *     @OA\Parameter(
     *           name="recipient_code",
     *           description="recipient_code",
     *           required=true",
     *           in="path",
     *           @OA\Schema(
     *               type="string"
     *           )
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success"
     *          )
     *       ),
     *     )
     */
    public function completeDeliveryToAddressByDriver(
        CompleteDeliveryToAddressByDriverRequest $request,
        CompleteDeliveryToAddressByDriverService $completeDeliveryToAddressByDriverService): JsonResponse
    {
        if (Gate::allows('complete-delivery-to-address-by-driver')) {
            try {
                $completeDeliveryToAddressByDriverService->handle($request->input('recipient_code'));
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, 400);
            }

            return response()->json(['success' => true]);
        }

        return response()->json(['message' => 'You do not have permission to complete the orders.'], 403);
    }

    /**
     * Mark udrop shipment as delivered by driver
     * 
     * @OA\Post(
     *      path="/api/order/mark-udrop-as-delivered",
     *      operationId="markUdropAsDelivered",
     *      tags={"Order"},
     *      summary="Mark udrop shipment as delivered by driver",
     *      description="Mark udrop shipment as delivered by driver",
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"order_id"},
     *              @OA\Property(property="order_id", type="integer", example=123),
     *          ),
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Udrop shipment marked as delivered successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", type="string", example="Udrop shipment marked as delivered successfully"),
     *          ),
     *      ),
     *      @OA\Response(
     *          response=400,
     *          description="Bad request",
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthorized",
     *      ),
     *      @OA\Response(
     *          response=403,
     *          description="Forbidden",
     *      ),
     * )
     */
    public function markUdropAsDelivered(
        MarkUdropAsDeliveredRequest $request,
        MarkUdropAsDeliveredService $markUdropAsDeliveredService): JsonResponse
    {
        if (Gate::allows('markUdropAsDelivered')) {
            try {
                $markUdropAsDeliveredService->handle($request->input('order_id'));
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, 400);
            }

            return response()->json(['success' => true]);
        }

        return response()->json(['message' => 'You do not have permission to mark udrop as delivered.'], 403);
    }

    public function getCreatedOrdersByOrderId(GetAllOrdersByOrderIdRequest $request,
    GetAllOrdersByOrderIdService $service
    ): JsonResponse|AnonymousResourceCollection
    {

        try {
            $orders = $service->handle($request->input('order_id'));
        } catch (BadRequestException $e) {
            $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

            return response()->json($response, status: 400);
        }

        return OrderResource::collection($orders);
    }
}
