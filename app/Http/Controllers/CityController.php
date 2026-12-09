<?php

namespace App\Http\Controllers;

use App\Http\Resources\City\CityResource;
use App\Models\City;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class CityController extends Controller
{
    public function getCities(): AnonymousResourceCollection|JsonResponse
    {
        try {
            $query = City::query();
            if(request()->has('showAll') && request()->showAll === 'false') {
                $query->whereHas('dropPoints', function($q) {
                    $q->where('is_active', true);
                });
            }

            $cities = $query->orderBy('order', 'desc')->get();
        } catch (BadRequestException $e) {
            $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

            return response()->json($response, 400);
        }

        return response()->json(CityResource::collection($cities));
    }
}
