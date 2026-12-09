<?php

namespace App\Services\Order;

use App\Models\DeliveryType;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\User;
use App\Services\OrderCodes\CreateCodesService;
use App\Services\File\BusinessImageService;
use App\Services\City\CityService;
use App\Traits\SmsTrait;
use Illuminate\Support\Facades\Log;

class CreateBusinessOrderService
{
    use SmsTrait;

    private BusinessImageService $businessImageService;
    private CreateCodesService $createCodesService;
    private CityService $cityService;

    public function __construct(
        BusinessImageService $businessImageService, 
        CreateCodesService $createCodesService, 
        CityService $cityService
    ) {
        $this->businessImageService = $businessImageService;
        $this->createCodesService = $createCodesService;
        $this->cityService = $cityService;
    }

    public function handle(array $data, User $user): array
    {
        // Check if we have multiple shipments
        if (isset($data['shipments']) && is_array($data['shipments'])) {
            // Images are already included in shipments as base64 strings (like sender)
            return $this->createMultipleBusinessOrders($data['shipments'], $user);
        }
        
        // Single shipment (backward compatibility)
        return $this->createBusinessOrder($data, $user);
    }
    
    /**
     * Add images from FormData to shipments
     */
    private function addImagesToShipments(array $shipments, array $formData): array
    {
        foreach ($shipments as $index => &$shipment) {
            $shipment['images'] = [];
            
            // Look for images in FormData with pattern: shipments[0][images][0], shipments[0][images][1], etc.
            foreach ($formData as $key => $value) {
                if (preg_match('/^shipments\[' . $index . '\]\[images\]\[(\d+)\]$/', $key, $matches)) {
                    $imageIndex = $matches[1];
                    $shipment['images'][$imageIndex] = $value;
                }
            }
            
            // Re-index images array
            $shipment['images'] = array_values($shipment['images']);
        }
        
        return $shipments;
    }
    
    /**
     * Create multiple business orders
     */
    private function createMultipleBusinessOrders(array $shipments, User $user): array
    {
        Log::info('[CreateBusinessOrderService] Creating multiple business orders', [
            'user_id' => $user->id,
            'shipments_count' => count($shipments)
        ]);
        
        $orderIds = [];
        
        foreach ($shipments as $index => $shipmentData) {
            Log::info('[CreateBusinessOrderService] Processing shipment', [
                'user_id' => $user->id,
                'shipment_index' => $index,
                'pickup_preference' => $shipmentData['pickup_preference'] ?? 'unknown',
                'delivery_type' => $shipmentData['delivery_type'] ?? 'unknown'
            ]);
            
            try {
                $shipmentOrderIds = $this->createBusinessOrder($shipmentData, $user);
                $orderIds = array_merge($orderIds, $shipmentOrderIds);
                
                Log::info('[CreateBusinessOrderService] Shipment processed successfully', [
                    'user_id' => $user->id,
                    'shipment_index' => $index,
                    'order_ids' => $shipmentOrderIds
                ]);
            } catch (\Exception $e) {
                Log::error('[CreateBusinessOrderService] Failed to process shipment', [
                    'user_id' => $user->id,
                    'shipment_index' => $index,
                    'error' => $e->getMessage()
                ]);
                throw new \Exception("Nepavyko sukurti siuntos #" . ($index + 1) . ": " . $e->getMessage());
            }
        }
        
        Log::info('[CreateBusinessOrderService] All shipments processed successfully', [
            'user_id' => $user->id,
            'total_orders_created' => count($orderIds),
            'order_ids' => $orderIds
        ]);
        
        return $orderIds;
    }

    /**
     * Create a business order based on pickup and delivery preferences
     */
    private function createBusinessOrder(array $data, User $user): array
    {
        Log::info('[CreateBusinessOrderService] Starting order creation', [
            'user_id' => $user->id,
            'pickup_preference' => $data['pickup_preference'] ?? 'drop_point',
            'delivery_type' => $data['delivery_type'] ?? 'unknown',
            'request_data_keys' => array_keys($data)
        ]);

        // Get business sender
        $businessSender = $user->businessSender;
        if (!$businessSender) {
            Log::error('[CreateBusinessOrderService] Business sender not found', ['user_id' => $user->id]);
            throw new \Exception('Verslo siuntėjas nerastas. Kreipkitės į administraciją.');
        }

        // Get delivery type
        $delivery = DeliveryType::whereName($data['delivery_type'])->first();
        if (!$delivery) {
            Log::error('[CreateBusinessOrderService] Invalid delivery type', [
                'delivery_type' => $data['delivery_type'],
                'user_id' => $user->id
            ]);
            throw new \Exception('Neteisingas pristatymo tipas. Bandykite dar kartą.');
        }

        // Determine order creation method based on pickup and delivery preferences
        $pickupPreference = $data['pickup_preference'] ?? 'drop_point';
        $deliveryType = $data['delivery_type'];
        
        // Debug: Check what data is available for routing
        Log::debug('createBusinessOrder: Routing data', [
            'pickup_preference' => $pickupPreference,
            'delivery_type' => $deliveryType,
            'droppoint_type' => $data['droppoint_type'] ?? 'NOT_SET',
            'data_keys' => array_keys($data)
        ]);
        
        // For drop_point delivery, check if it's actually udrop
        if ($deliveryType === 'drop_point' && isset($data['droppoint_type']) && $data['droppoint_type'] === 'udrop') {
            $effectiveDeliveryType = 'udrop';
        } else {
            $effectiveDeliveryType = $deliveryType;
        }
        
        $scenario = "{$pickupPreference} → {$effectiveDeliveryType}";

        Log::info('[CreateBusinessOrderService] Routing to scenario method', [
            'scenario' => $scenario,
            'user_id' => $user->id,
            'business_sender_id' => $businessSender->id,
            'delivery_type_id' => $delivery->id,
            'droppoint_type' => $data['droppoint_type'] ?? null
        ]);

        try {
            // Route to appropriate creation method
            return match ([$pickupPreference, $effectiveDeliveryType]) {
                ['office', 'drop_point'] => $this->createOfficeToDropPointOrder($data, $businessSender, $delivery),
                ['office', 'address'] => $this->createOfficeToAddressOrder($data, $businessSender, $delivery),
                ['office', 'udrop'] => $this->createOfficeToUdropOrder($data, $businessSender, $delivery),
                ['drop_point', 'drop_point'] => $this->createDropPointToDropPointOrder($data, $businessSender, $delivery),
                ['drop_point', 'address'] => $this->createDropPointToAddressOrder($data, $businessSender, $delivery),
                ['drop_point', 'udrop'] => $this->createDropPointToUdropOrder($data, $businessSender, $delivery),
                default => throw new \Exception("Nepavyko sukurti siuntos.")
            };
        } catch (\Exception $e) {
            Log::error('[CreateBusinessOrderService] Error in scenario execution', [
                'scenario' => $scenario,
                'error' => $e->getMessage(),
                'user_id' => $user->id,
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Create office to drop point order
     */
    private function createOfficeToDropPointOrder(array $data, $businessSender, DeliveryType $delivery): array
    {
        Log::info('[CreateBusinessOrderService] OFFICE → DROP_POINT scenario started', [
            'business_sender_id' => $businessSender->id,
            'delivery_city_id' => $data['delivery_city_id'] ?? 'null',
            'drop_off_id' => $data['drop_off_id'] ?? 'null',
            'office_address' => $data['office_address'] ?? 'null'
        ]);

        try {
            // Calculate price using CreateOrderService
            $createOrderService = app(\App\Services\Order\CreateOrderService::class);
            $routeType = $createOrderService->determineRouteType($data, $delivery);
            $price = $createOrderService->calculateBusinessPrice($data, $routeType, false);
            
            $orderData = [
                Order::COL_SENDER_ID => 1,
                Order::COL_BUSINESS_SENDER_ID => $businessSender->id,
                Order::COL_PICKUP_CITY_ID => null, // Office pickup - no city needed
                Order::COL_DELIVERY_CITY_ID => $data['delivery_city_id'],
                Order::COL_PRICE => $price,
                Order::COL_DELIVERY_TYPE_ID => $delivery->id,
                Order::COL_PICKUP_TYPE => Order::PICKUP_TYPE_OFFICE,
                Order::COL_STATUS => Order::STATUS_UNPAYED,
                Order::COL_SENDER_PHONE => $data['sender_phone'],
                Order::COL_RECIPIENT_PHONE => $data['recipient_phone'],
                Order::COL_FRAGILE => $data['fragile'] ? 1 : 0,
                Order::COL_ORDER_REF => $this->createOrderId(),
                // Office pickup fields
                Order::COL_PICKUP_ADDRESS => $data['office_address'] ?? '',
                Order::COL_PICKUP_ADDRESS_CITY => $data['office_address_city'] ?? '',
                Order::COL_PICKUP_ZIP_CODE => $data['office_address_zip_code'] ?? '',
                // Drop point delivery
                Order::COL_DROP_OFF_ID => $data['drop_off_id'],
            ];

            Log::info('[CreateBusinessOrderService] OFFICE → DROP_POINT order data prepared', [
                'order_data_keys' => array_keys($orderData),
                'calculated_price' => $price
            ]);

            return $this->finalizeOrderCreation($orderData, $data, false);
        } catch (\Exception $e) {
            Log::error('[CreateBusinessOrderService] OFFICE → DROP_POINT scenario failed', [
                'error' => $e->getMessage(),
                'business_sender_id' => $businessSender->id
            ]);
            throw $e;
        }
    }

    /**
     * Create office to address order
     */
    private function createOfficeToAddressOrder(array $data, $businessSender, DeliveryType $delivery): array
    {
        Log::info('[CreateBusinessOrderService] OFFICE → ADDRESS scenario started', [
            'business_sender_id' => $businessSender->id,
            'office_address' => $data['office_address'] ?? 'null',
            'drop_off_address' => $data['drop_off_address'] ?? 'null'
        ]);

        try {
            // Calculate price using CreateOrderService
            $createOrderService = app(\App\Services\Order\CreateOrderService::class);
            $routeType = $createOrderService->determineRouteType($data, $delivery);
            $price = $createOrderService->calculateBusinessPrice($data, $routeType, false);
            
            $orderData = [
                Order::COL_SENDER_ID => 1,
                Order::COL_BUSINESS_SENDER_ID => $businessSender->id,
                Order::COL_PICKUP_CITY_ID => null, // Office pickup - no city needed
                Order::COL_DELIVERY_CITY_ID => null, // Address delivery - no city ID needed
                Order::COL_PRICE => $price,
                Order::COL_DELIVERY_TYPE_ID => $delivery->id,
                Order::COL_PICKUP_TYPE => Order::PICKUP_TYPE_OFFICE,
                Order::COL_STATUS => Order::STATUS_UNPAYED,
                Order::COL_SENDER_PHONE => $data['sender_phone'],
                Order::COL_RECIPIENT_PHONE => $data['recipient_phone'],
                Order::COL_FRAGILE => $data['fragile'] ? 1 : 0,
                Order::COL_ORDER_REF => $this->createOrderId(),
                // Office pickup fields
                Order::COL_PICKUP_ADDRESS => $data['office_address'] ?? '',
                Order::COL_PICKUP_ADDRESS_CITY => $data['office_address_city'] ?? '',
                Order::COL_PICKUP_ZIP_CODE => $data['office_address_zip_code'] ?? '',
                // Address delivery
                Order::COL_DROP_OFF_ADDRESS => $data['drop_off_address'] ?? '',
                Order::COL_DROP_OFF_APARTMENT => $data['drop_off_apartment'] ?? null,
                Order::COL_DROP_OFF_ADDRESS_CITY => $data['delivery_city_name'] ?? '',
                Order::COL_DROP_OFF_ZIP_CODE => $data['drop_off_zip_code'] ?? '',
            ];

            Log::info('[CreateBusinessOrderService] OFFICE → ADDRESS order data prepared', [
                'pickup_city_id' => 'null (office)',
                'delivery_city_id' => 'null (address)'
            ]);

            return $this->finalizeOrderCreation($orderData, $data, false);
        } catch (\Exception $e) {
            Log::error('[CreateBusinessOrderService] OFFICE → ADDRESS scenario failed', [
                'error' => $e->getMessage(),
                'business_sender_id' => $businessSender->id
            ]);
            throw $e;
        }
    }

    /**
     * Create office to udrop order
     */
    private function createOfficeToUdropOrder(array $data, $businessSender, DeliveryType $delivery): array
    {
        // Validate udrop size
        if (!isset($data['udrop_size']) || empty($data['udrop_size'])) {
            throw new \Exception('Pasirinkite LP EXPRESS dydį.');
        }

        // Ensure pickup_type is set for route determination
        $data['pickup_type'] = $data['pickup_preference'] ?? 'office';

        // Calculate price using CreateOrderService
        $createOrderService = app(\App\Services\Order\CreateOrderService::class);
        $routeType = $createOrderService->determineRouteType($data, $delivery);
        $price = $createOrderService->calculateBusinessPrice($data, $routeType, true);
        
        $orderData = [
            Order::COL_SENDER_ID => 1,
            Order::COL_BUSINESS_SENDER_ID => $businessSender->id,
            Order::COL_PICKUP_CITY_ID => null, // Office pickup - no city needed
            Order::COL_DELIVERY_CITY_ID => $data['delivery_city_id'],
            Order::COL_PRICE => $price,
            Order::COL_DELIVERY_TYPE_ID => $delivery->id,
            Order::COL_PICKUP_TYPE => Order::PICKUP_TYPE_OFFICE,
                Order::COL_STATUS => Order::STATUS_UNPAYED,
            Order::COL_SENDER_PHONE => $data['sender_phone'],
            Order::COL_RECIPIENT_PHONE => $data['recipient_phone'],
            Order::COL_FRAGILE => $data['fragile'] ? 1 : 0,
            Order::COL_ORDER_REF => $this->createOrderId(),
            // Office pickup fields
            Order::COL_PICKUP_ADDRESS => $data['office_address'] ?? '',
            Order::COL_PICKUP_ADDRESS_CITY => $data['office_address_city'] ?? '',
            Order::COL_PICKUP_ZIP_CODE => $data['office_address_zip_code'] ?? '',
            // Udrop delivery
            Order::COL_DROP_OFF_ID => $data['drop_off_id'],
        ];

        return $this->finalizeOrderCreation($orderData, $data, true);
    }

    /**
     * Create drop point to drop point order
     */
    private function createDropPointToDropPointOrder(array $data, $businessSender, DeliveryType $delivery): array
    {
        // Calculate price using CreateOrderService
        $createOrderService = app(\App\Services\Order\CreateOrderService::class);
        $routeType = $createOrderService->determineRouteType($data, $delivery);
        $price = $createOrderService->calculateBusinessPrice($data, $routeType, false);
        
        $orderData = [
            Order::COL_SENDER_ID => 1,
            Order::COL_BUSINESS_SENDER_ID => $businessSender->id,
            Order::COL_PICKUP_CITY_ID => $data['pickup_city_id'],
            Order::COL_DELIVERY_CITY_ID => $data['delivery_city_id'],
            Order::COL_PRICE => $price,
            Order::COL_DELIVERY_TYPE_ID => $delivery->id,
            Order::COL_PICKUP_TYPE => Order::PICKUP_TYPE_DROP_POINT,
                Order::COL_STATUS => Order::STATUS_UNPAYED,
            Order::COL_SENDER_PHONE => $data['sender_phone'],
            Order::COL_RECIPIENT_PHONE => $data['recipient_phone'],
            Order::COL_FRAGILE => $data['fragile'] ? 1 : 0,
            Order::COL_ORDER_REF => $this->createOrderId(),
            // Drop point pickup
            Order::COL_PICKUP_ID => $data['pickup_id'],
            // Drop point delivery
            Order::COL_DROP_OFF_ID => $data['drop_off_id'],
        ];

        return $this->finalizeOrderCreation($orderData, $data, false);
    }

    /**
     * Create drop point to address order
     */
    private function createDropPointToAddressOrder(array $data, $businessSender, DeliveryType $delivery): array
    {
        // Calculate price using CreateOrderService
        $createOrderService = app(\App\Services\Order\CreateOrderService::class);
        $routeType = $createOrderService->determineRouteType($data, $delivery);
        $price = $createOrderService->calculateBusinessPrice($data, $routeType, false);
        
        $orderData = [
            Order::COL_SENDER_ID => 1,
            Order::COL_BUSINESS_SENDER_ID => $businessSender->id,
            Order::COL_PICKUP_CITY_ID => $data['pickup_city_id'],
            Order::COL_DELIVERY_CITY_ID => null, // Address delivery - no city ID needed
            Order::COL_PRICE => $price,
            Order::COL_DELIVERY_TYPE_ID => $delivery->id,
            Order::COL_PICKUP_TYPE => Order::PICKUP_TYPE_DROP_POINT,
                Order::COL_STATUS => Order::STATUS_UNPAYED,
            Order::COL_SENDER_PHONE => $data['sender_phone'],
            Order::COL_RECIPIENT_PHONE => $data['recipient_phone'],
            Order::COL_FRAGILE => $data['fragile'] ? 1 : 0,
            Order::COL_ORDER_REF => $this->createOrderId(),
            // Drop point pickup
            Order::COL_PICKUP_ID => $data['pickup_id'],
            // Address delivery
            Order::COL_DROP_OFF_ADDRESS => $data['drop_off_address'] ?? '',
            Order::COL_DROP_OFF_APARTMENT => $data['drop_off_apartment'] ?? null,
            Order::COL_DROP_OFF_ADDRESS_CITY => $data['delivery_city_name'] ?? '',
            Order::COL_DROP_OFF_ZIP_CODE => $data['drop_off_zip_code'] ?? '',
        ];

        return $this->finalizeOrderCreation($orderData, $data, false);
    }

    /**
     * Create drop point to udrop order
     */
    private function createDropPointToUdropOrder(array $data, $businessSender, DeliveryType $delivery): array
    {
        // Validate udrop size
        if (!isset($data['udrop_size']) || empty($data['udrop_size'])) {
            throw new \Exception('Pasirinkite Udrop dydį.');
        }

        // Calculate price using CreateOrderService
        $createOrderService = app(\App\Services\Order\CreateOrderService::class);
        $routeType = $createOrderService->determineRouteType($data, $delivery);
        $price = $createOrderService->calculateBusinessPrice($data, $routeType, true);
        
        $orderData = [
            Order::COL_SENDER_ID => 1,
            Order::COL_BUSINESS_SENDER_ID => $businessSender->id,
            Order::COL_PICKUP_CITY_ID => $data['pickup_city_id'],
            Order::COL_DELIVERY_CITY_ID => $data['delivery_city_id'],
            Order::COL_PRICE => $price,
            Order::COL_DELIVERY_TYPE_ID => $delivery->id,
            Order::COL_PICKUP_TYPE => Order::PICKUP_TYPE_DROP_POINT,
                Order::COL_STATUS => Order::STATUS_UNPAYED,
            Order::COL_SENDER_PHONE => $data['sender_phone'],
            Order::COL_RECIPIENT_PHONE => $data['recipient_phone'],
            Order::COL_FRAGILE => $data['fragile'] ? 1 : 0,
            Order::COL_ORDER_REF => $this->createOrderId(),
            // Drop point pickup
            Order::COL_PICKUP_ID => $data['pickup_id'],
            // Udrop delivery
            Order::COL_DROP_OFF_ID => $data['drop_off_id'],
        ];

        return $this->finalizeOrderCreation($orderData, $data, true);
    }

    /**
     * Finalize order creation with common steps
     */
    private function finalizeOrderCreation(array $orderData, array $originalData, bool $isUdropOrder): array
    {
        // Determine effective delivery type for scenario display
        $effectiveDeliveryType = $originalData['delivery_type'];
        if ($originalData['delivery_type'] === 'drop_point' && isset($originalData['droppoint_type']) && $originalData['droppoint_type'] === 'udrop') {
            $effectiveDeliveryType = 'udrop';
        }
        
        $scenario = "{$originalData['pickup_preference']} → {$effectiveDeliveryType}";
        
        Log::info('[CreateBusinessOrderService] Starting finalization', [
            'scenario' => $scenario,
            'is_udrop_order' => $isUdropOrder,
            'order_data_keys' => array_keys($orderData)
        ]);

        try {
            // Create order
            Log::info('[CreateBusinessOrderService] Creating order record', [
                'scenario' => $scenario,
                'pickup_city_id' => $orderData[Order::COL_PICKUP_CITY_ID] ?? 'null',
                'delivery_city_id' => $orderData[Order::COL_DELIVERY_CITY_ID] ?? 'null'
            ]);
            
            $order = Order::create($orderData);
            
            Log::info('[CreateBusinessOrderService] Order created successfully', [
                'scenario' => $scenario,
                'order_id' => $order->id,
                'order_ref' => $order->order_id
            ]);
            
            // Create order details
            $orderDetails = [
                OrderDetails::COL_ORDER_ID => $order->id,
                OrderDetails::COL_ORDER_WEIGHT => isset($originalData['order_weight']) ? (float)$originalData['order_weight'] : 0,
                OrderDetails::COL_LENGTH => array_key_exists('length', $originalData)
                    ? (int) $originalData['length']
                    : null,
                OrderDetails::COL_WIDTH => array_key_exists('width', $originalData)
                    ? (int) $originalData['width']
                    : null,
                OrderDetails::COL_HEIGHT => array_key_exists('height', $originalData)
                    ? (int) $originalData['height']
                    : null,
                OrderDetails::COL_ITEM_PRICE => $originalData['item_price'],
                OrderDetails::COL_ORDER_DESCRIPTION => $originalData['order_description'] ?? '',
                OrderDetails::COL_ORDER_TYPE => $originalData['order_type'],
            ];

            // Add udrop specific fields if applicable
            if ($isUdropOrder) {
                $orderDetails[OrderDetails::COL_UDROP_SIZE] = $originalData['udrop_size'];
                Log::info('[CreateBusinessOrderService] Added udrop size', [
                    'scenario' => $scenario,
                    'udrop_size' => $originalData['udrop_size']
                ]);
            }

            OrderDetails::create($orderDetails);
            Log::info('[CreateBusinessOrderService] Order details created', ['scenario' => $scenario]);

            // Handle images if provided (multipart files)
            if (isset($originalData['images']) && is_array($originalData['images'])) {
                try {
                    // Pasaugoti visą masyvą per BusinessImageService
                    $this->businessImageService->handle($order, $originalData['images']);
                    Log::info('[CreateBusinessOrderService] Images processed', [
                        'scenario' => $scenario,
                        'images_count' => count($originalData['images'])
                    ]);
                } catch (\Throwable $e) {
                    Log::error('[CreateBusinessOrderService] Failed to save images', [
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            // Create order codes
            Log::info('[CreateBusinessOrderService] Creating order codes', ['scenario' => $scenario]);
            $this->createCodesService->handle($order);

            // Send SMS notifications
            Log::info('[CreateBusinessOrderService] Sending SMS notifications', ['scenario' => $scenario]);
            $this->sendOrderCreatedSms($order);

            Log::info('[CreateBusinessOrderService] Business order created successfully', [
                'scenario' => $scenario,
                'order_id' => $order->id,
                'business_sender_id' => $order->business_sender_id,
                'shipment_code' => $order->shipment_code ?? 'not_generated_yet'
            ]);

            return [$order->id];
            
        } catch (\Exception $e) {
            Log::error('[CreateBusinessOrderService] Finalization failed', [
                'scenario' => $scenario,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }


    /**
     * Calculate price by weight
     */
    private function calculatePriceByWeight(float $weight, string $type): float
    {
        // TODO: Implement actual price calculation logic
        // For now, return a mock calculation
        return $weight * 0.5;
    }

    /**
     * Create order ID
     */
    private function createOrderId(): string
    {
        return 'BUS_' . time() . '_' . rand(1000, 9999);
    }

    /**
     * Send order created SMS
     */
    private function sendOrderCreatedSms(Order $order): void
    {
        try {
            // TODO: Implement SMS sending logic
            Log::info('SMS notification sent for business order', ['order_id' => $order->id]);
        } catch (\Exception $e) {
            Log::error('Failed to send SMS notification for business order', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}
