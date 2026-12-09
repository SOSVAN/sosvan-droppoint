<?php

namespace App\Http\Controllers;

use App\Http\Requests\DriverSettings\UpdateOrCreateSettingsRequest;
use App\Http\Resources\DriverSettings\DriverSettingsResource;
use App\Models\Driver;
use App\Models\DriverSetting;
use App\Services\DriverSettings\GetDriverSettingsService;
use App\Services\DriverSettings\UpdateOrCreateSettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class DriverSettingsController extends Controller
{
    /**
     * @OA\Post(
     *      path="/api/driver-settings/save",
     *      operationId="updateOrCreate",
     *      tags={"Driver settings"},
     *      summary="Update or create driver settings",
     *      description="Update or create driver settings",
     *     @OA\Parameter(
     *           name="driver_id",
     *           description="Driver id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer"
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="delivery_type",
     *           description="Order type",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="string"
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="pickup_cities",
     *           description="Pickup cities",
     *           in="path",
     *           @OA\Schema(
     *               type="array",
     *              @OA\Items(type="integer", example=1)
     *           ),
     *       ),
     *     @OA\Parameter(
     *           name="delivery_cities",
     *           description="Order cities",
     *           in="path",
     *           @OA\Schema(
     *                type="array",
     *              @OA\Items(type="integer", example=1)
     *           ),
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success"
     *          )
     *       ),
     *     )
     * @throws Exception
     */
    public function updateOrCreate(
        UpdateOrCreateSettingsRequest $request,
        Driver $driver,
        UpdateOrCreateSettingsService $updateOrCreateSettingsService
    ): JsonResponse {
        if (Gate::allows('create-driver-settings')) {
            try {
                $updateOrCreateSettingsService->handle($request, $driver->id);
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, 400);
            }

            return response()->json(['success' => 'true']);
        }

        return response()->json(['message' => 'You do not have permission to create or update driver settings.'], 403);
    }

    public function getDriverSettings(Driver $driver, GetDriverSettingsService $driverSettingsService): JsonResponse|DriverSettingsResource
    {
        if (Gate::allows('get-driver-settings', $driver)) {
            try {
                $settings = $driverSettingsService->handle($driver->id);
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, 400);
            }

            return new DriverSettingsResource($settings);
        }

        return response()->json(['message' => 'You do not have permission to get driver settings.'], 403);
    }

    /**
     * Gauti vairuotojo neapmokėtų pervežimų sumą
     */
    public function getDriverUnpaidAmount(Driver $driver): JsonResponse
    {
        if (Gate::allows('get-driver-settings', $driver)) {
            $unpaidAmount = $driver->getUnpaidAmount();
            $unpaidCount = $driver->getUnpaidOrdersCount();
            $totalPaid = $driver->getTotalPaidAmount();

            return response()->json([
                'unpaid_amount' => number_format($unpaidAmount, 2, '.', ''),
                'unpaid_orders_count' => $unpaidCount,
                'total_paid' => number_format($totalPaid, 2, '.', ''),
            ]);
        }

        return response()->json(['message' => 'You do not have permission to view driver payment information.'], 403);
    }
}
