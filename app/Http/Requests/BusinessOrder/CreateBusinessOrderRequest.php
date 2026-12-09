<?php

namespace App\Http\Requests\BusinessOrder;

use Illuminate\Foundation\Http\FormRequest;

class CreateBusinessOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasRole('BusinessSender');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        // Check if we have multiple shipments as array
        if ($this->has('shipments') && is_array($this->shipments)) {
            return $this->getMultipleShipmentsRules();
        }
        
        // Single shipment rules (backward compatibility)
        return $this->getSingleShipmentRules();
    }
    
    private function getMultipleShipmentsRules(): array
    {
        return [
            'shipments' => 'required|array|min:1',
            'shipments.*' => 'required|array',
            'shipments.*.pickup_preference' => 'required|in:office,drop_point',
            'shipments.*.pickup_type' => 'nullable|in:office,drop_point',
            'shipments.*.delivery_type' => 'required|in:drop_point,address',
            'shipments.*.sender_phone' => 'required|string|max:20',
            'shipments.*.recipient_phone' => 'required|string|max:20',
            'shipments.*.item_price' => 'required|numeric|min:0',
            'shipments.*.order_weight' => 'nullable|numeric|min:0',
            'shipments.*.length' => 'nullable|integer|max:9999',
            'shipments.*.width' => 'nullable|integer|max:9999',
            'shipments.*.height' => 'nullable|integer|max:9999',
            'shipments.*.order_description' => 'nullable|string|max:1000',
            'shipments.*.order_type' => 'required|string|max:100',
            'shipments.*.fragile' => 'boolean',
            'shipments.*.images' => 'sometimes|array|max:5',
            'shipments.*.images.*' => 'nullable',
            // Conditional rules for each shipment
            'shipments.*.pickup_city_id' => 'nullable|integer|exists:cities,id',
            'shipments.*.pickup_city_name' => 'nullable|string|max:255',
            'shipments.*.pickup_id' => 'nullable|integer|exists:drop_points,id',
            'shipments.*.pickup_name' => 'nullable|string|max:255',
            'shipments.*.delivery_city_id' => 'nullable|integer|exists:cities,id',
            'shipments.*.delivery_city_name' => 'nullable|string|max:255',
            'shipments.*.drop_off_id' => 'nullable|integer|exists:drop_points,id',
            'shipments.*.drop_off_name' => 'nullable|string|max:255',
            'shipments.*.drop_off_address' => 'nullable|string|max:500',
            'shipments.*.drop_off_apartment' => 'nullable|string|max:50',
            'shipments.*.drop_off_zip_code' => 'nullable|string|max:20',
            'shipments.*.office_address' => 'nullable|string|max:500',
            'shipments.*.office_address_city' => 'nullable|string|max:255',
            'shipments.*.office_address_zip_code' => 'nullable|string|max:20',
            'shipments.*.droppoint_type' => 'nullable|in:udrop,drop_point',
            'shipments.*.udrop_size' => 'nullable|string|max:50',
        ];
    }
    
    private function getSingleShipmentRules(): array
    {
        $rules = [
            // Basic required fields
            'pickup_preference' => 'required|in:office,drop_point',
            'delivery_type' => 'required|in:drop_point,address',
            'sender_phone' => 'required|string|max:20',
            'recipient_phone' => 'required|string|max:20',
            'item_price' => 'required|numeric|min:0',
            // weight is required for non-udrop flows; default nullable rule overridden below conditionally
            'order_weight' => 'nullable|numeric|min:0',
            'length' => 'nullable|integer|min:1|max:9999',
            'width' => 'nullable|integer|min:1|max:9999',
            'height' => 'nullable|integer|min:1|max:9999',
            'order_description' => 'nullable|string|max:1000',
            'order_type' => 'required|string|max:100',
            'fragile' => 'boolean',
            // Images are optional; accept up to 5 images
            'images' => 'sometimes|array|max:5',
            'images.*' => 'file|image|mimes:jpg,jpeg,png,webp|max:5120',
        ];

        // Pickup preference conditional rules
        if ($this->pickup_preference === 'drop_point') {
            // Drop point pickup requires city and drop point selection
            $rules['pickup_city_id'] = 'required|integer|exists:cities,id';
            $rules['pickup_city_name'] = 'required|string|max:255';
            $rules['pickup_id'] = 'required|integer|exists:drop_points,id';
            $rules['pickup_name'] = 'required|string|max:255';
        } else if ($this->pickup_preference === 'office') {
            // Office pickup requires office address details
            $rules['office_address'] = 'required|string|max:500';
            $rules['office_address_city'] = 'required|string|max:255';
            $rules['office_address_zip_code'] = 'required|string|max:20';
            // These are not needed for office pickup - don't validate them at all
        }

        // Delivery type conditional rules
        if ($this->delivery_type === 'drop_point') {
            // Drop point delivery requires city and drop point selection
            $rules['delivery_city_id'] = 'required|integer|exists:cities,id';
            $rules['delivery_city_name'] = 'required|string|max:255';
            $rules['drop_off_id'] = 'required|integer|exists:drop_points,id';
            $rules['drop_off_name'] = 'required|string|max:255';
            
            // Check if it's regular drop_point or udrop based on droppoint_type
            if ($this->droppoint_type === 'udrop') {
                $rules['droppoint_type'] = 'required|in:udrop';
                $rules['udrop_size'] = 'required|string|max:50';
                // Udrop uses size tiers, not weight
                $rules['order_weight'] = 'nullable|numeric|min:0';
            } else {
                $rules['droppoint_type'] = 'required|in:drop_point';
                // For regular drop point, weight is required
                $rules['order_weight'] = 'required|numeric|min:0.01';
            }
        } else if ($this->delivery_type === 'address') {
            // Address delivery requires delivery address details - NO delivery_city_id needed
            $rules['delivery_city_name'] = 'required|string|max:255';
            $rules['drop_off_address'] = 'required|string|max:500';
            $rules['drop_off_apartment'] = 'nullable|string|max:50';
            $rules['drop_off_zip_code'] = 'required|string|max:20';
            // These are not needed for address delivery
            $rules['delivery_city_id'] = 'nullable|integer|exists:cities,id';
            $rules['drop_off_id'] = 'nullable|integer|exists:drop_points,id';
            $rules['drop_off_name'] = 'nullable|string|max:255';
            // For address delivery, weight is required
            $rules['order_weight'] = 'required|numeric|min:0.01';
        }

        // Add remaining nullable fields only if not already defined
        if (!isset($rules['office_address'])) {
            $rules['office_address'] = 'nullable|string|max:500';
        }
        if (!isset($rules['office_address_city'])) {
            $rules['office_address_city'] = 'nullable|string|max:255';
        }
        if (!isset($rules['office_address_zip_code'])) {
            $rules['office_address_zip_code'] = 'nullable|string|max:20';
        }
        if (!isset($rules['drop_off_address'])) {
            $rules['drop_off_address'] = 'nullable|string|max:500';
        }
        if (!isset($rules['drop_off_apartment'])) {
            $rules['drop_off_apartment'] = 'nullable|string|max:50';
        }
        if (!isset($rules['drop_off_zip_code'])) {
            $rules['drop_off_zip_code'] = 'nullable|string|max:20';
        }
        if (!isset($rules['droppoint_type'])) {
            $rules['droppoint_type'] = 'nullable|in:udrop,drop_point';
        }
        if (!isset($rules['udrop_size'])) {
            $rules['udrop_size'] = 'nullable|string|max:50';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            // Basic fields
            'pickup_preference.required' => 'Pickup preference is required.',
            'pickup_preference.in' => 'Pickup preference must be either office or drop_point.',
            'delivery_type.required' => 'Delivery type is required.',
            'delivery_type.in' => 'Delivery type must be drop_point, address, or udrop.',
            
            // Contact information
            'sender_phone.required' => 'Sender phone number is required.',
            'recipient_phone.required' => 'Recipient phone number is required.',
            
            // Package information
            'item_price.required' => 'Item price is required.',
            'item_price.numeric' => 'Item price must be a number.',
            'item_price.min' => 'Item price must be at least 0.',
            'order_weight.required' => 'Shipment weight is required.',
            'order_weight.numeric' => 'Shipment weight must be a number.',
            'order_weight.min' => 'Shipment weight must be greater than 0.',
            'length.integer' => 'Shipment length must be a number.',
            'length.min' => 'Shipment length must be at least 1 cm.',
            'length.max' => 'Shipment length cannot exceed 9999 cm.',
            'width.integer' => 'Shipment width must be a number.',
            'width.min' => 'Shipment width must be at least 1 cm.',
            'width.max' => 'Shipment width cannot exceed 9999 cm.',
            'height.integer' => 'Shipment height must be a number.',
            'height.min' => 'Shipment height must be at least 1 cm.',
            'height.max' => 'Shipment height cannot exceed 9999 cm.',
            'fragile.boolean' => 'Fragile flag must be true or false.',
            
            // Drop point pickup validation messages
            'pickup_city_id.required' => 'Pickup city is required when using drop point pickup.',
            'pickup_city_id.exists' => 'Selected pickup city does not exist.',
            'pickup_city_name.required' => 'Pickup city name is required when using drop point pickup.',
            'pickup_id.required' => 'Pickup drop point is required when using drop point pickup.',
            'pickup_id.exists' => 'Selected pickup drop point does not exist.',
            'pickup_name.required' => 'Pickup drop point name is required when using drop point pickup.',
            
            // Office pickup validation messages
            'office_address.required' => 'Office address is required when using office pickup.',
            'office_address_city.required' => 'Office city is required when using office pickup.',
            'office_address_zip_code.required' => 'Office zip code is required when using office pickup.',
            
            // Drop point delivery validation messages
            'delivery_city_id.required' => 'Delivery city is required.',
            'delivery_city_id.exists' => 'Selected delivery city does not exist.',
            'delivery_city_name.required' => 'Delivery city name is required.',
            'drop_off_id.required' => 'Delivery drop point is required for drop point/udrop delivery.',
            'drop_off_id.exists' => 'Selected delivery drop point does not exist.',
            'drop_off_name.required' => 'Delivery drop point name is required for drop point/udrop delivery.',
            
            // Address delivery validation messages
            'drop_off_address.required' => 'Delivery address is required for address delivery.',
            'drop_off_zip_code.required' => 'Delivery zip code is required for address delivery.',
            
            // Udrop specific validation messages
            'droppoint_type.required' => 'Drop point type is required.',
            'droppoint_type.in' => 'Drop point type must be either drop_point or udrop.',
            'udrop_size.required' => 'Udrop size is required for udrop delivery.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Set default values if not provided
        $this->merge([
            'fragile' => $this->boolean('fragile', false),
            'order_weight' => $this->has('order_weight') && $this->input('order_weight') !== ''
                ? (float) $this->input('order_weight')
                : null,
        ]);
    }
}
