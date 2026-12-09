<?php

namespace App\Http\Controllers;

use App\Http\Requests\UnregisteredUser\GuestUserRequest;
use App\Models\User;
use App\Services\Order\CreateOrderService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class UnregisteredUserController extends Controller
{

    /**
     * @OA\Post(
     *      path="/api/unregistered-user/order/create",
     *      operationId="guestCreate",
     *      tags={"Orders"},
     *      summary="Create new order with unregistered user",
     *      description="IF delivery_type_id = 1 then drop_off_id is 'required'. IF delivery_type_id = 2 then drop_off_address is 'required'",
     *     @OA\Parameter(
     *           name="phone",
     *           description="guest phone",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="number",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="email",
     *           description="guest email",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="string",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="pickup_city_id",
     *           description="Pickup city id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer"
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="delivery_city_id",
     *           description="Order city id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer"
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="price",
     *           description="Order price",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="number",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="delivery_type_id",
     *           description="Order type id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="pickup_id",
     *           description="pickup drop point id",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="integer",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="drop_off_id",
     *           description="drop off drop point id",
     *           required=false,
     *           in="path",
     *           @OA\Schema(
     *               type="integer",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="drop_off_address",
     *           description="drop off address",
     *           required=false,
     *           in="path",
     *           @OA\Schema(
     *               type="integer",
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="recipient_phone",
     *           description="recipient phone",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="number",
     *           )
     *       ),
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success"
     *          )
     *       ),
     *     )
     */

    public function createOrder(GuestUserRequest $request, CreateOrderService $createOrderService): JsonResponse
    {
        try {
            if (Auth()->check()) {
                return response()->json(['message' => 'You are logged in.'], 403);
            }
            $user = User::whereHas('roles', function ($query) {
                $query->where('name', 'Guest');
            })->first();

            $ordersIds = $createOrderService->handle($request->all()['data'], $user);
        } catch (BadRequestException $e) {
            $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

            return response()->json($response, 400);
        }

        return response()->json(['success' => true, 'ids' => $ordersIds]);
    }
}
