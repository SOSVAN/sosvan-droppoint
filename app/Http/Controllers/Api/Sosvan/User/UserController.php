<?php

namespace App\Http\Controllers\Api\Sosvan\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sosvan\User\UserCreateRequest;
use App\Http\Requests\Sosvan\User\UserCreateWithoutHashRequest;
use App\Http\Requests\Sosvan\User\UserUpdateRequest;
use App\Http\Requests\Sosvan\User\UserVerifyEmailRequest;
use App\Http\Resources\User\UserResource;
use App\Services\Sosvan\SosvanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private SosvanService $sosvanService;

    public function __construct(SosvanService $sosvanService)
    {
        $this->sosvanService = $sosvanService;
    }


    /**
     * @param Request $request
     * @return UserResource|\Illuminate\Http\JsonResponse|void
     */
    public function create(UserCreateRequest $request)
    {
        try {
            return (new UserResource($this->sosvanService->createDriver($request->all())))->additional([
                'status' => 'success',
                'message' => 'Sėkmingai sukurtas',
            ]);
        } catch (\Exception $exception) {
            return response()->json(array(
                'status' => 'error',
                'message' => $exception->getMessage(),
            ), 500);
        }
    }

    /**
     * Sukuria vairuotoją nehashuodami slaptažodžio, prieš tai patikrina ar vartotojas neegzistuoja.
     */
    public function createWithoutHash(UserCreateWithoutHashRequest $request)
    {
        try {
            return (new UserResource($this->sosvanService->createDriverWithoutHash($request->validated())))->additional([
                'status' => 'success',
                'message' => 'Sėkmingai sukurtas (slaptažodis nehashuojamas)',
            ]);
        } catch (\InvalidArgumentException $exception) {
            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage(),
            ], 422);
        } catch (\Exception $exception) {
            return response()->json(array(
                'status' => 'error',
                'message' => $exception->getMessage(),
            ), 500);
        }
    }

    /**
     * @param Request $request
     * @param $email
     * @return UserResource|JsonResponse
     */
    public function updateDriverByEmail(UserUpdateRequest $request, $email): JsonResponse|UserResource
    {
        try {
            return (new UserResource($this->sosvanService->updateDriverById($email, $request->all())))->additional([
                'status' => 'success',
                'message' => 'Sėkmingai atnaujintas',
            ]);
        } catch (\Exception $exception) {
            return response()->json(array(
                'status' => 'error',
                'message' => $exception->getMessage(),
            ), 500);
        }
    }

    /**
     * @param Request $request
     * @param $email
     * @return JsonResponse|UserResource
     */
    public function deleteDriverByEmail(Request $request, $email): \Illuminate\Http\JsonResponse|UserResource
    {
        try {
            return response()->json([
                'user' => $this->sosvanService->daleteDriverById($email),
            ]);
        } catch (\Exception $exception) {
            return response()->json(array(
                'status' => 'error',
                'message' => $exception->getMessage(),
            ), 500);
        }
    }

    /**
     * Patikrina ar vartotojas jau patvirtintas ir, jei reikia, pažymi kaip patvirtintą.
     */
    public function verifyEmail(UserVerifyEmailRequest $request)
    {
        try {
            return (new UserResource($this->sosvanService->verifyDriverEmail($request->validated()['email'])))->additional([
                'status' => 'success',
                'message' => 'El. paštas patvirtintas',
            ]);
        } catch (\Exception $exception) {
            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage(),
            ], 500);
        }
    }
}
