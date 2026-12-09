<?php

namespace App\Http\Resources\OrderDetails;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'order_weight' => $this->order_weight,
            'length' => $this->length,
            'width' => $this->width,
            'height' => $this->height,
            'udrop_size' => $this->udrop_size,
            'item_price' => $this->item_price,
            'order_description' => $this->order_description,
            'order_type' => $this->order_type,
        ];
    }
}
