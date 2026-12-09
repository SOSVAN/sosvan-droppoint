<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\UserUpdateRequest;
use App\Models\User;
use App\Services\User\DeleteService;
use Google\Cloud\Core\Exception\BadRequestException;
use App\Services\User\UpdateService;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    private UpdateService $updateService;
    private DeleteService $deleteService;

    public function __construct(UpdateService $updateService, DeleteService $deleteService)
    {
        $this->updateService = $updateService;
        $this->deleteService = $deleteService;
    }

    public function update(UserUpdateRequest $request, User $user)
    {
        if (Gate::allows('update-user-profile', $user)) {
            try {
                $this->updateService->handle($request, $user);
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, 400);
            }

            return response()->json(['success' => true]);
        }

        return response()->json(['message' => 'You do not have permission to update user.'], 403);
    }


    public function deleteUser(User $user)
    {
        if (Gate::allows('delete-user', $user)) {
            try {
                $this->deleteService->handle($user);
            } catch (BadRequestException $e) {
                $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

                return response()->json($response, 400);
            }

            return response()->json(['success' => true]);
        }

        return response()->json(['message' => 'You do not have permission to delete this user.'], 403);
    }
}
