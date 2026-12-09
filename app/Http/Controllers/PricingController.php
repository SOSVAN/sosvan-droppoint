<?php

namespace App\Http\Controllers;

use App\Models\Pricing;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    /**
     * Get pricing for sender with droppoint routes
     * Supports: droppoint_to_droppoint, droppoint_to_udrop, droppoint_to_address
     * Also handles office routes by switching to business_sender pricing
     */
    public function getSenderPricing(Request $request, $type, $category)
    {
        $routeType = $request->get('route_type', 'droppoint_to_droppoint');
        
        // If route_type starts with 'office_', use business_sender pricing instead
        $priceFor = str_starts_with($routeType, 'office_') ? 'business_sender' : 'sender';
        
        $pricing = Pricing::active()
            ->where('type', $type)
            ->where('category', $category)
            ->where('price_for', $priceFor)
            ->where('route_type', $routeType)
            ->orderBy('order')
            ->get();
            
        return response()->json($pricing);
    }

    /**
     * Get pricing for business sender with droppoint routes
     * Supports: droppoint_to_droppoint, droppoint_to_udrop, droppoint_to_address, office_to_droppoint, office_to_address
     */
    public function getBusinessSenderPricing(Request $request, $type, $category)
    {
        $routeType = $request->get('route_type', 'droppoint_to_droppoint');
        
        $pricing = Pricing::active()
            ->where('type', $type)
            ->where('category', $category)
            ->where('price_for', 'business_sender')
            ->where('route_type', $routeType)
            ->orderBy('order')
            ->get();
            
        return response()->json($pricing);
    }
}
