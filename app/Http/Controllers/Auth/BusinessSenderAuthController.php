<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\BusinessSenderRegisterRequest;
use App\Http\Requests\Auth\BusinessSenderCreateProfileRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use App\Models\BusinessSender;
use App\Services\User\BusinessSenderRegistrationService;
use App\Mail\BusinessAccountVerificationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tymon\JWTAuth\Facades\JWTAuth;

class BusinessSenderAuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwtauth', ['except' => ['register', 'login']]);
    }

    /**
     * Register a new business sender
     */
    public function register(BusinessSenderRegisterRequest $request, BusinessSenderRegistrationService $registrationService): JsonResponse
    {
        try {
            $registrationService->handle($request);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Verslo siuntėjas sėkmingai užregistruotas. Laukite administratoriaus patvirtinimo.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Registracijos klaida: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Login for business area (allow users without business profile to login)
     */
    public function login(LoginRequest $request): JsonResponse|UserResource
    {
        $credentials = $request->only('email', 'password');
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Vartotojas nerastas',
            ], 401);
        }

        $rememberMe = $request->input('remember_me');
        $rememberMe ? $token = JWTAuth::setTTL(525600)->attempt($credentials) : $token = JWTAuth::attempt($credentials);
        
        if (!$token) {
            return response()->json([
                'status' => 'error',
                'message' => 'Neteisingi prisijungimo duomenys',
            ], 401);
        }

        $user = JWTAuth::user();
        $user->load(['roles', 'businessSender']);

        // Determine if user has business profile
        $hasBusiness = (bool) $user->businessSender;

        // If user has business profile but not BusinessSender role, assign it (persist)
        if ($hasBusiness && ! $user->hasRole('BusinessSender')) {
            $user->assignRole('BusinessSender');
            $user->load('roles');
        }

        // Always return only BusinessSender in the response roles
        if ($hasBusiness) {
            $user->setRelation('roles', $user->roles->where('name', 'BusinessSender'));
        } else {
            // Fake a BusinessSender role in response without persisting
            $fakeRole = new \Spatie\Permission\Models\Role(['name' => 'BusinessSender']);
            $user->setRelation('roles', collect([$fakeRole]));
        }
        
        $user->token = (object) ['token' => $token];

        $userData = (new UserResource($user))->resolve();
        $userData['has_business'] = $hasBusiness;
        $userData['business_verified'] = $hasBusiness ? $user->businessSender->isVerifiedByAdmin() : false;
        $userData['business_active'] = $hasBusiness ? $user->businessSender->isActive() : false;
        $userData['notifications_enabled'] = $hasBusiness ? (bool) $user->businessSender->notifications_enabled : false;

        return response()->json([
            'status' => 'success',
            'data' => $userData
        ]);
    }

    /**
     * Create business profile for existing authenticated user
     */
    public function createProfile(BusinessSenderCreateProfileRequest $request): JsonResponse
    {
        try {
            /** @var User $user */
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Neautorizuota',
                ], 401);
            }

            if ($user->businessSender) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Verslo profilis jau sukurtas',
                ], 422);
            }

            // Create only the BusinessSender record for this user
            $businessSender = BusinessSender::create([
                'user_id' => $user->id,
                'business_name' => $request->business_name,
                'business_code' => $request->business_code,
                'business_phone' => $user->phone, // Use user's phone for business phone
                'business_address' => $request->business_address,
                'business_city' => $request->business_city,
                'business_zip_code' => $request->business_zip_code,
                'vat_number' => $request->vat_number,
                'business_description' => $request->business_description,
                'business_type' => $request->business_type,
                'admin_verified' => false,
                'is_active' => true,
            ]);

            // Assign BusinessSender role if not present
            if (! $user->hasRole('BusinessSender')) {
                $user->assignRole('BusinessSender');
            }

            // Send admin notification
            Mail::to('sosvanltd@gmail.com')->queue(new BusinessAccountVerificationRequest($businessSender));

            return response()->json([
                'status' => 'success',
                'message' => 'Verslo profilis sėkmingai sukurtas. Laukite administratoriaus patvirtinimo.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nepavyko sukurti verslo profilio: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get business sender profile
     */
    public function profile(): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user->hasRole('BusinessSender')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Neturite prieigos prie šio funkcionalumo',
            ], 403);
        }

        $user->load(['roles', 'businessSender']);
        
        return response()->json([
            'status' => 'success',
            'data' => new UserResource($user),
        ]);
    }

    /**
     * Check if business sender can access system
     */
    public function checkAccess(): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user->hasRole('BusinessSender')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Neturite prieigos prie šio funkcionalumo',
            ], 403);
        }

        $businessSender = $user->businessSender;
        
        if (!$businessSender) {
            return response()->json([
                'status' => 'error',
                'message' => 'Verslo siuntėjo duomenys nerasti',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'is_verified' => $businessSender->isVerifiedByAdmin(),
                'is_active' => $businessSender->isActive(),
                'verification_status' => $businessSender->isVerifiedByAdmin() ? 'verified' : 'pending',
                'business_name' => $businessSender->business_name,
                'business_code' => $businessSender->business_code,
            ],
        ]);
    }
}
