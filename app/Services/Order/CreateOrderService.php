<?php

namespace App\Services\Order;

use App\Models\DeliveryType;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Pricing;
use App\Models\UnregisteredSender;
use App\Services\OrderCodes\CreateCodesService;
use App\Services\File\StoreImageService;
use App\Services\City\CityService;
use App\Traits\SmsTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CreateOrderService
{
    use SmsTrait;

    private StoreImageService $storeImageService;
    private CreateCodesService $createCodesService;
    private CityService $cityService;

    public function __construct(StoreImageService $storeImageService, CreateCodesService $createCodesService, CityService $cityService)
    {
        $this->storeImageService = $storeImageService;
        $this->createCodesService = $createCodesService;
        $this->cityService = $cityService;
    }

    public function handle($data, $unregisteredUser = null): string
    {
        return $this->createOrder($data, $unregisteredUser);
    }

    /**
     * @throws \Exception
     */
    private function createOrder($data, $unregisteredUser): string
    {
        $sender = $this->getSender($unregisteredUser);
        $orderIds = [];
        $orderId = $this->createOrderId();

        foreach ($data as $orderData) {
            $delivery = DeliveryType::whereName($orderData['delivery_type'])->first();
            $valueByDeliveryType = $this->getValueByDeliveryType($delivery, $orderData);
            
            // Check if this is an udrop order
            $isUdropOrder = isset($orderData['droppoint_type']) && $orderData['droppoint_type'] === 'udrop';
            
            // Determine route type and calculate price
            $routeType = $this->determineRouteType($orderData, $delivery);
            $price = $this->calculatePrice($orderData, $routeType, $isUdropOrder);
                
                // Validate that the calculated price matches the submitted price
            if ($price != $orderData[Order::COL_PRICE]) {
                    throw new \Exception('Įvyko kainos nesutapimas. Prašome patikrinti kiekį ir kainą.');
            }

            $order = [
                Order::COL_SENDER_ID => $sender,
                Order::COL_PICKUP_CITY_ID => $orderData[Order::COL_PICKUP_CITY_ID],
                Order::COL_PRICE => $orderData[Order::COL_PRICE],
                Order::COL_DELIVERY_TYPE_ID => $delivery->id,
                Order::COL_PICKUP_ID => $orderData[Order::COL_PICKUP_ID],
                Order::COL_STATUS => Order::STATUS_UNPAYED,
                Order::COL_SENDER_PHONE => $orderData[Order::COL_SENDER_PHONE],
                Order::COL_RECIPIENT_PHONE => $orderData[Order::COL_RECIPIENT_PHONE],
                Order::COL_FRAGILE => array_key_exists(Order::COL_FRAGILE, $orderData) ? $orderData[Order::COL_FRAGILE] : 0,
                Order::COL_ORDER_REF => $orderId
            ];
            $order = array_merge($order, $valueByDeliveryType);
            $order = Order::create($order);
            $orderIds[] = $order->id;

            $orderDetails = [
                OrderDetails::COL_ORDER_WEIGHT => $orderData[OrderDetails::COL_ORDER_WEIGHT],
                OrderDetails::COL_LENGTH => array_key_exists(OrderDetails::COL_LENGTH, $orderData)
                    ? (int) $orderData[OrderDetails::COL_LENGTH]
                    : null,
                OrderDetails::COL_WIDTH => array_key_exists(OrderDetails::COL_WIDTH, $orderData)
                    ? (int) $orderData[OrderDetails::COL_WIDTH]
                    : null,
                OrderDetails::COL_HEIGHT => array_key_exists(OrderDetails::COL_HEIGHT, $orderData)
                    ? (int) $orderData[OrderDetails::COL_HEIGHT]
                    : null,
                OrderDetails::COL_UDROP_SIZE => $orderData[OrderDetails::COL_UDROP_SIZE] ?? null,
                OrderDetails::COL_ITEM_PRICE => $orderData[OrderDetails::COL_ITEM_PRICE],
                OrderDetails::COL_ORDER_DESCRIPTION => $orderData[OrderDetails::COL_ORDER_DESCRIPTION],
                OrderDetails::COL_ORDER_TYPE => $orderData[OrderDetails::COL_ORDER_TYPE],
                OrderDetails::COL_ORDER_ID => $order->id
            ];
            OrderDetails::create($orderDetails);

            if (isset($orderData['images'])) {
                try {
                    $this->storeImageService->handle($order, $orderData['images']);
                } catch (\Exception $exception) {
                    Log::error($exception->getMessage());
                }
            }

            if ($unregisteredUser) {
                $this->setUnauthorizedUserData($sender, $orderData, $order->id);
            }

            $this->createCodesService->handle($order);
        }

        return $orderId;
    }

    private function getValueByDeliveryType($delivery, $data): array
    {
        $valueByDeliveryType = [];
        if ($delivery->name == DeliveryType::DELIVERY_TYPE_DROP_POINT) {
            $valueByDeliveryType = [
                Order::COL_DROP_OFF_ID => $data[Order::COL_DROP_OFF_ID],
                Order::COL_DELIVERY_CITY_ID => $data[Order::COL_DELIVERY_CITY_ID],
            ];
        }

        if ($delivery->name == DeliveryType::DELIVERY_TYPE_ADDRESS) {
            $valueByDeliveryType = [
                Order::COL_DROP_OFF_ADDRESS => $data[Order::COL_DROP_OFF_ADDRESS],
                Order::COL_DROP_OFF_APARTMENT => $data[Order::COL_DROP_OFF_APARTMENT] ?? null,
                Order::COL_DROP_OFF_ADDRESS_CITY => $data['delivery_city_name'],
                Order::COL_DELIVERY_CITY_ID => null, // Explicitly set to null for address delivery
                Order::COL_DROP_OFF_ZIP_CODE => $data['drop_off_zip_code'] ?? '', // Always include, even if empty
            ];
        }

        return $valueByDeliveryType;
    }

    private function setUnauthorizedUserData($id, $data, $orderId)
    {
        UnregisteredSender::create([
            UnregisteredSender::COL_SENDER_ID => $id,
            UnregisteredSender::COL_EMAIL => $data['email'],
            UnregisteredSender::COL_PHONE => $data['sender_phone'],
            UnregisteredSender::COL_ORDER_ID => $orderId
        ]);
    }

    private function getSender($unauthorized)
    {
        if(is_null($unauthorized)) return Auth::user()->sender->id;

        return $unauthorized->sender->id;
    }

    private function createOrderId()
    {
        $latestOrder = Order::latest('order_id')->first();

        if ($latestOrder) {
            $lastCode = $latestOrder->order_id;
            $lastNumber = (int) substr($lastCode, 2);
        } else {
            $lastNumber = 0;
        }
        $newNumber = $lastNumber + 1;

        return 'OD' . str_pad($newNumber, 10, '0', STR_PAD_LEFT);
    }

    /**
     * Determine route type based on order data and delivery type
     */
    public function determineRouteType(array $orderData, DeliveryType $delivery): string
    {
        $pickupType = $orderData['pickup_type'] ?? 'drop_point';
        $deliveryType = $delivery->name;
        $isUdrop = isset($orderData['droppoint_type']) && $orderData['droppoint_type'] === 'udrop';

        return match (true) {
            $pickupType === 'office' && $deliveryType === 'drop_point' && $isUdrop => Pricing::ROUTE_TYPE_OFFICE_TO_UDROP,
            $pickupType === 'office' && $deliveryType === 'drop_point' => Pricing::ROUTE_TYPE_OFFICE_TO_DROPPOINT,
            $pickupType === 'office' && $deliveryType === 'address' => Pricing::ROUTE_TYPE_OFFICE_TO_ADDRESS,
            $pickupType === 'drop_point' && $deliveryType === 'drop_point' && $isUdrop => Pricing::ROUTE_TYPE_DROPPOINT_TO_UDROP,
            $pickupType === 'drop_point' && $deliveryType === 'drop_point' => Pricing::ROUTE_TYPE_DROPPOINT_TO_DROPPOINT,
            $pickupType === 'drop_point' && $deliveryType === 'address' => Pricing::ROUTE_TYPE_DROPPOINT_TO_ADDRESS,
            default => throw new \Exception('Nepalaikomas maršruto tipas: ' . $pickupType . ' → ' . $deliveryType)
        };
    }

    /**
     * Calculate price based on order data, route type and order type
     */
    public function calculatePrice(array $orderData, string $routeType, bool $isUdropOrder): float
    {
        if ($isUdropOrder) {
            return $this->calculateUdropPrice($orderData, $routeType);
        }

        return $this->calculateWeightBasedPrice($orderData, $routeType);
    }

    public function calculateBusinessPrice(array $orderData, string $routeType, bool $isUdropOrder): float
    {
        if ($isUdropOrder) {
            return $this->calculateBusinessUdropPrice($orderData, $routeType);
        }

        return $this->calculateBusinessWeightBasedPrice($orderData, $routeType);
    }

    /**
     * Calculate price for Udrop orders based on size
     */
    private function calculateUdropPrice(array $orderData, string $routeType): float
    {
        if (!isset($orderData['udrop_size']) || empty($orderData['udrop_size'])) {
            throw new \Exception('Udrop dydis yra privalomas.');
        }

        $pricing = Pricing::active()
            ->where('type', 'size')
            ->where('category', 'udrop')
            ->where('route_type', $routeType)
            ->where('price_for', 'sender')
            ->where('id', (int) $orderData['udrop_size'])
            ->first();

        if (!$pricing) {
            throw new \Exception('Neteisingas LP EXPRESS dydis arba maršruto tipas.');
        }

        return (float) $pricing->price;
    }

    /**
     * Calculate price for Business Udrop orders based on size
     */
    private function calculateBusinessUdropPrice(array $orderData, string $routeType): float
    {
        if (!isset($orderData['udrop_size']) || empty($orderData['udrop_size'])) {
            throw new \Exception('LP EXPRESS dydis yra privalomas.');
        }

        $pricing = Pricing::active()
            ->where('type', 'size')
            ->where('category', 'udrop')
            ->where('route_type', $routeType)
            ->where('price_for', 'business_sender')
            ->where('id', (int) $orderData['udrop_size'])
            ->first();

        if (!$pricing) {
            throw new \Exception('Neteisingas LP EXPRESS dydis arba maršruto tipas.');
        }

        return (float) $pricing->price;
    }

    /**
     * Calculate price for weight-based orders
     */
    private function calculateWeightBasedPrice(array $orderData, string $routeType): float
    {
        $weight = (float) $orderData[OrderDetails::COL_ORDER_WEIGHT];
        
        if ($weight <= 0) {
            throw new \Exception('Neteisingas siuntos svoris.');
        }

        $category = $this->getCategoryFromRouteType($routeType);
        
        $pricing = Pricing::active()
            ->where('type', 'weight')
            ->where('category', $category)
            ->where('route_type', $routeType)
            ->where('price_for', 'sender')
            ->where(function ($query) use ($weight) {
                $query->where(function ($q) use ($weight) {
                    $q->where('min_value', '<=', $weight)
                      ->where('max_value', '>=', $weight);
                })->orWhere(function ($q) use ($weight) {
                    $q->whereNull('max_value')
                      ->where('min_value', '<=', $weight);
                });
            })
            ->orderBy('min_value', 'asc')
            ->first();

        if (!$pricing) {
            // If no specific pricing found, get the highest weight category
            $pricing = Pricing::active()
                ->where('type', 'weight')
                ->where('category', $category)
                ->where('route_type', $routeType)
                ->where('price_for', 'sender')
                ->orderBy('max_value', 'desc')
                ->first();
        }

        if (!$pricing) {
            throw new \Exception('Nerasta kainų informacija šiam maršruto tipui: ' . $routeType);
        }

        return (float) $pricing->price;
    }

    /**
     * Calculate price for Business weight-based orders
     */
    private function calculateBusinessWeightBasedPrice(array $orderData, string $routeType): float
    {
        $weight = (float) $orderData[OrderDetails::COL_ORDER_WEIGHT];
        
        if ($weight <= 0) {
            throw new \Exception('Neteisingas siuntos svoris.');
        }

        $category = $this->getCategoryFromRouteType($routeType);
        
        $pricing = Pricing::active()
            ->where('type', 'weight')
            ->where('category', $category)
            ->where('route_type', $routeType)
            ->where('price_for', 'business_sender')
            ->where(function ($query) use ($weight) {
                $query->where(function ($q) use ($weight) {
                    $q->where('min_value', '<=', $weight)
                      ->where('max_value', '>=', $weight);
                })->orWhere(function ($q) use ($weight) {
                    $q->whereNull('max_value')
                      ->where('min_value', '<=', $weight);
                });
            })
            ->orderBy('min_value', 'asc')
            ->first();

        if (!$pricing) {
            // If no specific pricing found, get the highest weight category
            $pricing = Pricing::active()
                ->where('type', 'weight')
                ->where('category', $category)
                ->where('route_type', $routeType)
                ->where('price_for', 'business_sender')
                ->orderBy('max_value', 'desc')
                ->first();
        }

        if (!$pricing) {
            throw new \Exception('Nerasta kainų informacija šiam maršruto tipui: ' . $routeType);
        }

        return (float) $pricing->price;
    }

    /**
     * Get category from route type
     */
    private function getCategoryFromRouteType(string $routeType): string
    {
        return match ($routeType) {
            Pricing::ROUTE_TYPE_DROPPOINT_TO_ADDRESS,
            Pricing::ROUTE_TYPE_OFFICE_TO_ADDRESS => 'address',
            Pricing::ROUTE_TYPE_DROPPOINT_TO_DROPPOINT,
            Pricing::ROUTE_TYPE_OFFICE_TO_DROPPOINT => 'drop_point',
            default => 'drop_point'
        };
    }

    /**
     * Calculate price by weight for driver/carrier (legacy method for compatibility)
     * @deprecated Use Pricing model directly instead
     */
    public function calculatePriceByWeight($weight, $type): float
    {
        Log::warning('Using deprecated calculatePriceByWeight method. Consider using Pricing model directly.');
        
        $routeType = Pricing::ROUTE_TYPE_DROPPOINT_TO_DROPPOINT;
        $category = 'drop_point';
        
        $pricing = Pricing::active()
            ->where('type', 'weight')
            ->where('category', $category)
            ->where('route_type', $routeType)
            ->where('price_for', $type === 'carrier' ? 'driver' : 'sender')
            ->where(function ($query) use ($weight) {
                $query->where(function ($q) use ($weight) {
                    $q->where('min_value', '<=', $weight)
                      ->where('max_value', '>=', $weight);
                });
            })
            ->orderBy('min_value', 'asc')
            ->first();

        if (!$pricing) {
            // Fallback to highest weight category
            $pricing = Pricing::active()
                ->where('type', 'weight')
                ->where('category', $category)
                ->where('route_type', $routeType)
                ->where('price_for', $type === 'carrier' ? 'driver' : 'sender')
                ->orderBy('max_value', 'desc')
                ->first();
        }

        return $pricing ? $pricing->price : 0.0;
    }
}
