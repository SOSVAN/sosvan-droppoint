<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\User\UserResource;
use App\Models\City;
use App\Models\DriverSetting;
use App\Models\User;
use App\Models\UserVerify;
use App\Services\User\RegistrationService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwtauth', ['except' => ['login', 'register', 'verifyAccount']]);
    }

    /**
     * @OA\Post(
     *      path="/api/register",
     *      operationId="register",
     *      tags={"Auth"},
     *      summary="Register",
     *      description="Create new user",
     *     @OA\Parameter(
     *           name="name",
     *           description="User name",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="string"
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="surname",
     *           description="User surname",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="string"
     *           )
     *       ),
     *     @OA\Parameter(
     *           name="phone",
     *           description="User phone",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="string",
     *           ),
     *       ),
     *     @OA\Parameter(
     *           name="email",
     *           description="User email",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="string",
     *           ),
     *       ),
     *     @OA\Parameter(
     *           name="password",
     *           description="User password, password must contain capitalized letter, lower case letter, number and symbol",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="string",
     *           ),
     *       ),
     *     @OA\Parameter(
     *           name="password_confirmation",
     *           description="User password confirmation",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="string",
     *           ),
     *       ),
     *     @OA\Parameter(
     *           name="registration_type",
     *           description="User registration type",
     *           required=true,
     *           in="path",
     *           @OA\Schema(
     *               type="string",
     *               enum = {"driver", "sender"},
     *           ),
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success"
     *          )
     *       ),
     *     )
     */
    public function register(RegisterRequest $request, RegistrationService $registrationService): JsonResponse
    {
        try {
            $registrationService->handle($request);
        } catch (BadRequestException $e) {
            $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

            return response()->json($response, 400);
        }

        return response()->json(['success' => true]);
    }

    /**
     * @OA\Post(
     *      path="/api/login",
     *      operationId="login",
     *      tags={"Auth"},
     *      summary="Login",
     *      description="user login",
     *      @OA\Parameter(
     *            name="email",
     *            description="User email",
     *            required=true,
     *            in="path",
     *            @OA\Schema(
     *                type="string"
     *            )
     *        ),
     *      @OA\Parameter(
     *            name="password",
     *            description="User password",
     *            required=true,
     *            in="path",
     *            @OA\Schema(
     *                type="string"
     *            )
     *        ),
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *       ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthenticated",
     *      )
     *     )
     */
    public function login(LoginRequest $request): JsonResponse|UserResource
    {
        $credentials = $request->only('email', 'password');
        $userType = $request->input('user_type'); // Get user type from request
        $user = User::where('email', $credentials['email'])->first();

        $rememberMe = $request->input('remember_me');
        $rememberMe ? $token = auth()->setTTL(525600)->attempt($credentials) : $token = auth()->attempt($credentials);
        if (!$token) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized',
            ], 401);
        }

        $user = Auth::user();
        $user->load(['roles', 'driver', 'sender']);

        // Login based on user_type from frontend
        // Login based on user_type from frontend
        if ($userType === 'sender') {
            if (!$user->hasRole('Sender')) {
                $user->assignRole('Sender');
            }

            if (!$user->sender) {
                \App\Models\Sender::create([
                    'user_id' => $user->id,
                    'bonus' => null,
                    'unregistered' => 0
                ]);
                $user->load('sender');
            }

            // paliekam tik Sender role
            $user->setRelation('roles', $user->roles->where('name', 'Sender'));
        } elseif ($userType === 'driver') {
            if (!$user->hasRole('Driver')) {
                $user->assignRole('Driver');
            }

            // paliekam tik Driver role
            $user->setRelation('roles', $user->roles->where('name', 'Driver'));
        }


        if ($user->hasRole('Driver')) {
            // add settings if not set
            if ($user->driver) {
                if (!$user->driver->settings) {
                    DriverSetting::create([
                        'driver_id' => $user->driver->id,
                        'pickup_cities' => City::pluck('id'),
                        'delivery_cities' => City::pluck('id'),
                        'delivery_type_id' => 1,
                    ]);
                }
            }
        }

        $user->token = (object) ['token' => $token];


        return new UserResource($user);
    }

    public function me()
    {
        $user = Auth::user();
        if ($user) {

            if ($user->hasRole('Driver')) {
                // add settings if not set
                if ($user->driver) {
                    if (!$user->driver->settings) {
                        DriverSetting::create([
                            'driver_id' => $user->driver->id,
                            'pickup_cities' => City::pluck('id'),
                            'delivery_cities' => City::pluck('id'),
                            'delivery_type_id' => 1,
                        ]);
                    }
                }
            }


            return new UserResource($user);
        }
    }

    /**
     * @OA\Post(
     *      path="/api/logout",
     *      operationId="logout",
     *      tags={"Auth"},
     *      summary="Logout",
     *      description="Logout authenticated user",
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *       ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthenticated",
     *      )
     *     )
     */
    public function logout(): JsonResponse
    {
        //        Auth::logout();

        return response()->json([
            'status' => 'success',
        ]);
    }

    /**
     * @OA\Post(
     *      path="/api/refresh",
     *      operationId="refresh",
     *      tags={"Auth"},
     *      summary="Refresh",
     *      description="Refresh authenticated user token",
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *       ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthenticated",
     *      )
     *     )
     */
    public function checkToken(): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthenticated',
            ], 401);
        }

        $user->load(['roles', 'driver', 'sender', 'businessSender', 'dropPoint']);

        return response()->json([
            'status' => 'success',
            'data' => (new UserResource($user))->resolve(),
        ]);
    }

    /**
     * Refresh JWT token
     */
    public function refresh(): JsonResponse
    {
        try {
            $newToken = JWTAuth::refresh();
            $user = JWTAuth::user();
            
            return response()->json([
                'status' => 'success',
                'token' => $newToken,
                'data' => [
                    'user' => $user,
                    'token' => $newToken
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token refresh failed'
            ], 401);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/account/verify/{token}",
     *      operationId="verifyAccount",
     *      tags={"Auth"},
     *      summary="Verify account",
     *      description="User email verification after registration",
     *      @OA\Parameter(
     *              name="token",
     *              description="verification token",
     *              required=true,
     *              in="query",
     *              @OA\Schema(
     *                  type="string"
     *              )
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *       )
     *     )
     * @throws Exception
     */
    public function verifyAccount($token)
    {
        $verifyUser = UserVerify::where('token', $token)->first();

        if (is_null($verifyUser)) {
            throw new Exception("Sorry your email cannot be identified.");
        }

        $user = $verifyUser->user;

        if ($user->is_email_verified) {
            return response()->json([
                'message' => 'email already verified',
            ]);
        }

        $verifyUser->user->is_email_verified = 1;
        $verifyUser->user->email_verified_at = Carbon::now()->toDateTimeString();
        $verifyUser->user->save();

        return redirect('/');
    }
}
