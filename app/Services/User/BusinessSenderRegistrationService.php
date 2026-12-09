<?php

namespace App\Services\User;

use App\Models\BusinessSender;
use App\Models\User;
use App\Models\UserVerify;
use App\Mail\EmailVerification;
use App\Mail\BusinessAccountVerificationRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class BusinessSenderRegistrationService
{
    public function handle($request): void
    {
        $businessSender = $this->createBusinessSender($request);
        $this->sendAdminNotification($businessSender);
    }

    private function createBusinessSender($request): BusinessSender
    {
        // Create user
        $user = User::create([
            'name' => $request->name,
            'surname' => $request->surname,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Create business sender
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
            'admin_verified' => false, // Default: not verified by admin
            'is_active' => true,
        ]);

        // Assign role
        $user->assignRole('BusinessSender');

        // Send email verification
        $this->sendEmailVerification($user);
        
        return $businessSender;
    }

    private function sendEmailVerification(User $user): void
    {
        $token = Str::random(64);

        UserVerify::create([
            'user_id' => $user->id,
            'token' => $token
        ]);

        Mail::to($user->email)->queue(new EmailVerification($token));
    }

    private function sendAdminNotification(BusinessSender $businessSender): void
    {
        // Send notification to admin email
        Mail::to('sosvanltd@gmail.com')->queue(new BusinessAccountVerificationRequest($businessSender));
    }
}
