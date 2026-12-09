<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DropPoint;
use App\Models\City;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class DropPointManagementController extends Controller
{
    public function index(): JsonResponse
    {
        if (Gate::allows('manage-drop-points') && Auth::user()->email === 'sosvanltd@gmail.com') {
            $dropPoints = DropPoint::with(['user'])
                ->leftJoin('cities', 'drop_points.city', '=', 'cities.id')
                ->select('drop_points.*', 'cities.name as city_name')
                ->get();
            
            return response()->json($dropPoints);
        }
        
        return response()->json(['message' => 'Unauthorized'], 403);
    }
    
    public function updateStatus(Request $request, DropPoint $dropPoint): JsonResponse
    {
        if (Gate::allows('manage-drop-points') && Auth::user()->email === 'sosvanltd@gmail.com') {
            $validated = $request->validate([
                'is_active' => 'required|boolean',
            ]);
            
            $dropPoint->update([
                'is_active' => $validated['is_active'],
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Drop point status updated successfully',
                'drop_point' => $dropPoint
            ]);
        }
        
        return response()->json(['message' => 'Unauthorized'], 403);
    }
    
    public function getDropPointsByCity(City $city): JsonResponse
    {
        if (Gate::allows('manage-drop-points') && Auth::user()->email === 'sosvanltd@gmail.com') {
            $dropPoints = DropPoint::leftJoin('users', 'drop_points.user_id', '=', 'users.id')
                ->where('drop_points.city', $city->id)
                ->whereNull('users.deleted_at') 
                ->select('drop_points.*')
                ->get();
            
            return response()->json($dropPoints);
        }
        
        return response()->json(['message' => 'Unauthorized'], 403);
    }
}
