<?php

namespace App\Http\Controllers;

use App\Http\Resources\DeliveryType\DeliveryTypeResource;
use App\Models\DeliveryType;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DeliveryTypeController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return DeliveryTypeResource::collection(DeliveryType::all());
    }
}
