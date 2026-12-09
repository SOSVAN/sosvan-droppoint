<?php

namespace App\Services\OrderCodes;

use App\Models\OrdersCodes;
use App\Models\Order;
use App\Models\CityCode;


class CreateCodesService
{
    public function __construct(
        private RecipientCodeService $recipientCodeService,
    ) {
    }

    public function handle(Order $order): void
    {
        $this->create($order->id);
    }

    private function create($id): void
    {
       OrdersCodes::create([
        OrdersCodes::COL_ORDER_ID => $id,
        OrdersCodes::COL_SENDER_CODE => $this->generateUniqueCode("S"),
        OrdersCodes::COL_RECIPIENT_CODE => $this->recipientCodeService->generateUniqueCode(),
       ]);
       
       // Generate shipment code based on delivery type
       $order = Order::find($id);
       if ($order) {
           $shipmentCode = $this->generateShipmentCode($order);
           $order->update(['shipment_code' => $shipmentCode]);
       }
    }

    private function generateUniqueCode($type)
    {
        $characters = '0123456789';
        $charactersNumber = strlen($characters);
        $codeLength = 8;

        $code = '';

        while (strlen($code) < $codeLength) {
            $position = rand(0, $charactersNumber - 1);
            $character = $characters[$position];
            $code = $code.$character;
        }

        if ($type === "S" && OrdersCodes::where('sender_code', $type.$code)->exists()) {
            return $this->generateUniqueCode($type);
        }

        return $type.$code;
    }

    private function generateShipmentCode(Order $order): string
    {
        // Get city name from order
        $cityName = $this->getCityName($order);
        
        // Determine delivery type
        $deliveryType = $this->determineDeliveryType($order);
        
        // Generate shipment code using CityCode model
        return CityCode::getNextShipmentCode($cityName, $deliveryType);
    }

    /**
     * Get city name from order for shipment code generation
     */
    private function getCityName(Order $order): string
    {
        // Naudojame naujas Order modelio metodus
        $deliveryCity = $order->getDeliveryCityName();
        if ($deliveryCity) {
            return $deliveryCity;
        }
        
        // Fallback to drop point city relation
        if ($order->dropOffDropPoint && $order->dropOffDropPoint->cityRelation) {
            return $order->dropOffDropPoint->cityRelation->name;
        }
        
        // Last fallback to pickup city
        $pickupCity = $order->getPickupCityName();
        if ($pickupCity) {
            return $pickupCity;
        }
        
        // If no city found, use default
        return 'Unknown';
    }

    /**
     * Determine delivery type from order
     */
    private function determineDeliveryType(Order $order): string
    {
        // Check if this is udrop order (based on drop_off_id and drop point type)
        if ($order->dropOffDropPoint && $order->dropOffDropPoint->type === 'udrop') {
            return CityCode::DELIVERY_TYPE_UDROP;
        }
        
        // Get delivery type from order
        $deliveryType = $order->deliveryType;
        
        if (!$deliveryType) {
            return CityCode::DELIVERY_TYPE_ADDRESS; // Default to address delivery
        }
        
        return match($deliveryType->name) {
            'drop_point' => CityCode::DELIVERY_TYPE_DROP_POINT,
            'address' => CityCode::DELIVERY_TYPE_ADDRESS,
            default => CityCode::DELIVERY_TYPE_ADDRESS
        };
    }
}
