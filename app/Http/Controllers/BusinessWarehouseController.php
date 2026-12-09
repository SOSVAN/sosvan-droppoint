<?php

namespace App\Http\Controllers;

use App\Models\DroppointWarehouseAddress;
use App\Models\BusinessSender;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BusinessWarehouseController extends Controller
{
    /**
     * Get all warehouse addresses for the authenticated business sender
     */
    public function index(): JsonResponse
    {
        try {
            $user = Auth::user();
            $businessSender = BusinessSender::where('user_id', $user->id)->first();

            if (!$businessSender) {
                return response()->json([
                    'success' => false,
                    'message' => 'Business sender profile not found'
                ], 404);
            }

            $warehouses = $businessSender->warehouseAddresses()
                ->where('is_active', true)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $warehouses,
                'count' => $warehouses->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving warehouse addresses',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a new warehouse address
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'address' => 'required|string|max:255',
                'city' => 'required|string|max:100',
                'zip_code' => 'required|string|max:20',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'is_active' => 'boolean'
            ], [
                'address.required' => 'Adresas yra privalomas',
                'address.max' => 'Adresas negali būti ilgesnis nei 255 simboliai',
                'city.required' => 'Miestas yra privalomas',
                'city.max' => 'Miestas negali būti ilgesnis nei 100 simbolių',
                'zip_code.required' => 'Pašto kodas yra privalomas',
                'zip_code.max' => 'Pašto kodas negali būti ilgesnis nei 20 simbolių',
                'latitude.numeric' => 'Platuma turi būti skaičius',
                'latitude.between' => 'Platuma turi būti tarp -90 ir 90',
                'longitude.numeric' => 'Ilguma turi būti skaičius',
                'longitude.between' => 'Ilguma turi būti tarp -180 ir 180',
                'is_active.boolean' => 'Aktyvumo statusas turi būti true arba false'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = Auth::user();
            $businessSender = BusinessSender::where('user_id', $user->id)->first();

            if (!$businessSender) {
                return response()->json([
                    'success' => false,
                    'message' => 'Business sender profile not found'
                ], 404);
            }

            // Check warehouse limit (max 50 warehouses per business sender)
            $currentCount = $businessSender->warehouseAddresses()->count();
            
            if ($currentCount >= 50) {
                return response()->json([
                    'success' => false,
                    'message' => 'Maximum warehouse limit reached. You can have up to 50 warehouses.',
                    'data' => null
                ], 422);
            }

            $warehouse = DroppointWarehouseAddress::create([
                'business_sender_id' => $businessSender->id,
                'address' => $request->address,
                'city' => $request->city,
                'zip_code' => $request->zip_code,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'is_active' => $request->get('is_active', true)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Sandėlio adresas sėkmingai išsaugotas',
                'data' => $warehouse
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating warehouse address',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update a warehouse address
     */
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'address' => 'required|string|max:255',
                'city' => 'required|string|max:100',
                'zip_code' => 'required|string|max:20',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'is_active' => 'boolean'
            ], [
                'address.required' => 'Adresas yra privalomas',
                'address.max' => 'Adresas negali būti ilgesnis nei 255 simboliai',
                'city.required' => 'Miestas yra privalomas',
                'city.max' => 'Miestas negali būti ilgesnis nei 100 simbolių',
                'zip_code.required' => 'Pašto kodas yra privalomas',
                'zip_code.max' => 'Pašto kodas negali būti ilgesnis nei 20 simbolių',
                'latitude.numeric' => 'Platuma turi būti skaičius',
                'latitude.between' => 'Platuma turi būti tarp -90 ir 90',
                'longitude.numeric' => 'Ilguma turi būti skaičius',
                'longitude.between' => 'Ilguma turi būti tarp -180 ir 180',
                'is_active.boolean' => 'Aktyvumo statusas turi būti true arba false'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = Auth::user();
            $businessSender = BusinessSender::where('user_id', $user->id)->first();

            if (!$businessSender) {
                return response()->json([
                    'success' => false,
                    'message' => 'Business sender profile not found'
                ], 404);
            }

            $warehouse = DroppointWarehouseAddress::where('id', $id)
                ->where('business_sender_id', $businessSender->id)
                ->first();

            if (!$warehouse) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sandėlio adresas nerastas'
                ], 404);
            }

            $warehouse->update([
                'address' => $request->address,
                'city' => $request->city,
                'zip_code' => $request->zip_code,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'is_active' => $request->get('is_active', $warehouse->is_active)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Sandėlio adresas sėkmingai atnaujintas',
                'data' => $warehouse
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating warehouse address',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a warehouse address
     */
    public function destroy($id): JsonResponse
    {
        try {
            $user = Auth::user();
            $businessSender = BusinessSender::where('user_id', $user->id)->first();

            if (!$businessSender) {
                return response()->json([
                    'success' => false,
                    'message' => 'Business sender profile not found'
                ], 404);
            }

            $warehouse = DroppointWarehouseAddress::where('id', $id)
                ->where('business_sender_id', $businessSender->id)
                ->first();

            if (!$warehouse) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sandėlio adresas nerastas'
                ], 404);
            }

            $warehouse->delete();

            return response()->json([
                'success' => true,
                'message' => 'Sandėlio adresas sėkmingai ištrintas'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting warehouse address',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get a specific warehouse address
     */
    public function show($id): JsonResponse
    {
        try {
            $user = Auth::user();
            $businessSender = BusinessSender::where('user_id', $user->id)->first();

            if (!$businessSender) {
                return response()->json([
                    'success' => false,
                    'message' => 'Business sender profile not found'
                ], 404);
            }

            $warehouse = DroppointWarehouseAddress::where('id', $id)
                ->where('business_sender_id', $businessSender->id)
                ->first();

            if (!$warehouse) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sandėlio adresas nerastas'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $warehouse
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving warehouse address',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
