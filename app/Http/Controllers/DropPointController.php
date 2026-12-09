<?php

namespace App\Http\Controllers;

use App\Http\Requests\DropPoint\CompletePickupRequest;
use App\Http\Requests\DropPoint\DeliverShipmentsRequest;
use App\Http\Requests\DropPoint\GetDropPointsByCityRequest;
use App\Http\Requests\DropPoint\ReceiveSenderOrderRequest;
use App\Http\Requests\DropPoint\PickupShipmentsRequest;
use App\Http\Requests\DropPoint\UpdateDriverPickupShipmentsRequest;
use App\Http\Resources\DropPoint\DropPointResource;
use App\Http\Resources\DropPoint\GetDriverPickupShipmentsResource;
use App\Models\City;
use App\Models\Order;
use App\Services\DropPoint\GetDropPointByCityService;
use App\Services\DropPoint\UpdatePickupShipmentsService;
use Auth;
use Illuminate\Http\Request;
use App\Services\DropPoint\ReceiveSenderOrderService;
use App\Services\DropPoint\PickupShipmentsService;
use App\Services\DropPoint\DeliverShipmentsService;
use App\Services\DropPoint\CompletePickupService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class DropPointController extends Controller
{
    /**
     * @OA\Post(
     *      path="/api/drop-point/receive-sender-order",
     *      operationId="receiveSenderOrder",
     *      tags={"Drop point"},
     *      summary="Receive sender orders",
     *      description="Receive sender orders",
     *     @OA\Parameter(
     *           name="shipment_code",
     *           description="shipment_code",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="string"
     *           )
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success"
     *          )
     *       ),
     *     )
     */
    public function receiveSenderOrder(
        ReceiveSenderOrderRequest $request,
        ReceiveSenderOrderService $receiveSenderOrderService
    ): JsonResponse
    {
        if (Gate::allows('receive-sender-order')) {
            try {
                $receiveSenderOrderService->handle($request->input('shipment_code'));
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, 400);
            }

            return response()->json(['success' => true]);
        }

        return response()->json(['message' => 'You do not have permission to receive the orders.'], 403);
    }

    /**
     * @OA\Post(
     *      path="/api/drop-point/pickup-shipments",
     *      operationId="pickupShipments",
     *      tags={"Drop point"},
     *      summary="Driver pickup shipments",
     *      description="Driver pickup shipments",
     *     @OA\Parameter(
     *           name="driver_code",
     *           description="diver_code",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="string"
     *           )
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success"
     *          )
     *       ),
     *     )
     */
    public function getDriverPickupShipments(
        PickupShipmentsRequest $request,
        PickupShipmentsService $pickupShipmentsService): JsonResponse|AnonymousResourceCollection
    {
        if (Gate::allows('pickup-shipments')) {
            try {
                $shipments = $pickupShipmentsService->handle($request->input('driver_code'));
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, 400);
            }

            return GetDriverPickupShipmentsResource::collection($shipments);
        }

        return response()->json(['message' => 'You do not have permission to pickup the orders.'], 403);
    }

    public function updateDriverPickupShipments(UpdateDriverPickupShipmentsRequest $request, UpdatePickupShipmentsService $service): JsonResponse
    {
        try {
            $service->handle($request->input('data'));
        } catch (BadRequestException $e) {
            $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

            return response()->json($response, 400);
        }

        return response()->json(['success' => true]);
    }

    /**
     * @OA\Post(
     *      path="/api/drop-point/deliver-shipments",
     *      operationId="deliverShipments",
     *      tags={"Drop point"},
     *      summary="Driver deliver shipments",
     *      description="Driver deliver shipments",
     *     @OA\Parameter(
     *           name="deliver_shipments_codes",
     *           description="deliver_shipments_codes",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="array",
     *  @OA\Items(type="string")
     *           )
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success"
     *          )
     *       ),
     *     )
     */
    public function deliverShipments(
        DeliverShipmentsRequest $request,
        DeliverShipmentsService $deliverShipmentsService
    ): JsonResponse
    {
        if (Gate::allows('deliver-shipments')) {
            try {
                $result = $deliverShipmentsService->handle($request->input('deliver_shipments_codes'));
                return response()->json([
                    'status' => true,
                    'message' => 'Siunta sėkmingai pristatyta',
                ]);
            } catch (\Exception $e) {
                $response = [
                    'status' => false,
                    'message' => $e->getMessage(),
                ];

                return response()->json($response, 200);
            }
        }

        return response()->json([
            'status' => false,
            'message' => 'You do not have permission to deliver the orders.'
        ], 403);
    }

    /**
     * @OA\Post(
     *      path="/api/drop-point/complete-pickup",
     *      operationId="completePickup",
     *      tags={"Drop point"},
     *      summary="Recipient receives a shipment",
     *      description="Recipient receives a shipment",
     *     @OA\Parameter(
     *           name="recipient_code",
     *           description="recipient_code",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="string"
     *           )
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success"
     *          )
     *       ),
     *     )
     */
    public function completePickup(
        CompletePickupRequest $request,
        CompletePickupService $completePickupService): JsonResponse
    {
        if (Gate::allows('complete-pickup')) {
            try {
                $order = $completePickupService->handle($request->input('recipient_code'));

                return response()->json([
                    'status' => true,
                    'message' => 'Jūsų siunta sėkmingai atiduota gavėjui.',
                    'shipping_code' => $order->shipment_code,
                ]);
            } catch (\Exception $e) {
                $response = [
                    'message' => $e->getMessage(),
                    'status' => false
                ];

                return response()->json($response, 200);
            }
        }

        return response()->json(['message' => 'You do not have permission to complete the orders.'], 403);
    }

    public function getDropPointsByCity(
        City $city,
        GetDropPointByCityService $service,
        Request $request): JsonResponse|AnonymousResourceCollection
    {
        try {
            $type = $request->route('type');
            $drop_points = $service->handle($city, $type);
        } catch (BadRequestException $e) {
            $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

            return response()->json($response, 400);
        }
        return DropPointResource::collection($drop_points);
    }

    public function getStatistics(): JsonResponse
    {
        $user = Auth::user();

        return response()->json([
            'receiver_collects_package_count' => $user->dropPoint->receiver_collects_package_count,
            'sender_hands_over_package_count' => $user->dropPoint->sender_hands_over_package_count,
            'carrier_picks_up_package_count' => $user->dropPoint->carrier_picks_up_package_count,
            'carrier_delivers_package_count' => $user->dropPoint->carrier_delivers_package_count,
        ]);
    }

    public function getAllDropPoints(): AnonymousResourceCollection
    {
        $dropPoints = \App\Models\DropPoint::where('is_active', 1)
            ->publiclyVisible()
            ->with(['cityRelation', 'user'])
            ->get();
        return DropPointResource::collection($dropPoints);
    }
}
