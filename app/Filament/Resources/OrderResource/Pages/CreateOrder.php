<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\OrdersCodes;
use App\Models\Sender;
use App\Models\User;
use App\Models\DeliveryType;
use App\Services\OrderCodes\CreateCodesService;
use App\Services\Order\CreateOrderService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Generuoti order_id (order_ref)
        $data['order_id'] = $this->createOrderId();
        
        // Nustatyti status kaip apmokėtą (admin kuria nemokamai)
        $data['status'] = Order::STATUS_PENDING;
        
        // Išsaugoti sender_type prieš pašalinant
        $senderType = $data['sender_type'] ?? null;
        
        // Tvarkyti guest siuntėjo logiką
        if (isset($data['sender_type'])) {
            if ($data['sender_type'] === 'guest') {
                $data['sender_id'] = 1; // Guest sender ID
                $data['business_sender_id'] = null;
            } elseif ($data['sender_type'] === 'business') {
                $data['sender_id'] = 1; // Business orders also use sender_id = 1
            }
            // Pašalinti sender_type, nes jo nėra duomenų bazėje
            unset($data['sender_type']);
        }
        
        // Apskaičiuoti kainą naudojant CreateOrderService
        try {
            $createOrderService = app(CreateOrderService::class);
            
            // Paruošti duomenis kainos skaičiavimui
            $orderDataForPrice = [
                'pickup_type' => $data['pickup_type'],
                'delivery_type' => $data['delivery_type_id'], // Reikės konvertuoti
                'droppoint_type' => $data['droppoint_type'] ?? null,
                'order_weight' => $data['order_weight'] ?? 0,
                'udrop_size' => $data['udrop_size'] ?? null,
            ];
            
            // Gauti delivery type objektą
            $delivery = DeliveryType::find($data['delivery_type_id']);
            if (!$delivery) {
                throw new \Exception('Delivery type not found');
            }
            
            // Jei droppoint_type yra udrop, reikia naudoti drop_point delivery type route nustatymui
            if (isset($orderDataForPrice['droppoint_type']) && $orderDataForPrice['droppoint_type'] === 'udrop') {
                $orderDataForPrice['delivery_type'] = 'drop_point';
                $deliveryForRoute = DeliveryType::whereName('drop_point')->first();
            } else {
                $orderDataForPrice['delivery_type'] = $delivery->name;
                $deliveryForRoute = $delivery;
            }
            
            // Nustatyti route type
            $routeType = $createOrderService->determineRouteType($orderDataForPrice, $deliveryForRoute);
            
            // Ar tai udrop užsakymas?
            $isUdropOrder = isset($orderDataForPrice['droppoint_type']) && $orderDataForPrice['droppoint_type'] === 'udrop';
            
            // Apskaičiuoti kainą pagal siuntėjo tipą
            if ($senderType === 'business') {
                $data['price'] = $createOrderService->calculateBusinessPrice($orderDataForPrice, $routeType, $isUdropOrder);
            } else {
                $data['price'] = $createOrderService->calculatePrice($orderDataForPrice, $routeType, $isUdropOrder);
            }
        } catch (\Exception $e) {
            \Log::error('Failed to calculate order price in admin', [
                'error' => $e->getMessage(),
                'data' => $data
            ]);
            $data['price'] = 0;
        }
        
        return $data;
    }

    protected function handleRecordCreation(array $data): Model
    {
        // Sukurti užsakymą
        $order = Order::create([
            'sender_id' => $data['sender_id'],
            'business_sender_id' => $data['business_sender_id'] ?? null,
            'pickup_city_id' => $data['pickup_city_id'] ?? null,
            'delivery_city_id' => $data['delivery_city_id'] ?? null,
            'price' => $data['price'],
            'delivery_type_id' => $data['delivery_type_id'],
            'pickup_type' => $data['pickup_type'],
            'status' => $data['status'],
            'pickup_id' => $data['pickup_id'] ?? null,
            'pickup_address' => $data['pickup_address'] ?? null,
            'pickup_address_city' => $data['pickup_address_city'] ?? null,
            'pickup_zip_code' => $data['pickup_zip_code'] ?? null,
            'pickup_deadline_note' => $data['pickup_deadline_note'] ?? null,
            'drop_off_id' => $data['drop_off_id'] ?? null,
            'drop_off_address' => $data['drop_off_address'] ?? null,
            'drop_off_apartment' => $data['drop_off_apartment'] ?? null,
            'drop_off_address_city' => $data['drop_off_address_city'] ?? null,
            'drop_off_zip_code' => $data['drop_off_zip_code'] ?? null,
            'recipient_phone' => $data['recipient_phone'],
            'sender_phone' => $data['sender_phone'],
            'fragile' => $data['fragile'] ?? false,
            'order_id' => $data['order_id'],
        ]);

        // Sukurti order details
        OrderDetails::create([
            'order_id' => $order->id,
            'order_weight' => $data['order_weight'] ?? 0,
            'order_description' => $data['order_description'] ?? '',
            'item_price' => $data['item_price'] ?? 0,
            'order_type' => $data['order_type'] ?? 'Personal',
            'udrop_size' => $data['udrop_size'] ?? null,
        ]);

        // Įkelti reikalingus relationships prieš generuojant shipment_code
        $order->load([
            'pickupCity',
            'deliveryCity',
            'pickupDropPoint',
            'dropOffDropPoint.cityRelation',
            'deliveryType'
        ]);

        // Sukurti order codes IR shipment_code naudojant CreateCodesService
        $createCodesService = app(CreateCodesService::class);
        $createCodesService->handle($order);

        // Perkrauti order su shipment_code
        $order->refresh();

        return $order;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->record]);
    }

    private function createOrderId(): string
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
}

