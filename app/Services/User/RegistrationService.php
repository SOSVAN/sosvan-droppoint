<?php

namespace App\Services\User;

use App\Models\Driver;
use App\Models\DropPoint;
use App\Models\Sender;
use App\Models\User;
use App\Models\UserVerify;
use App\Mail\EmailVerification;
use App\Services\City\CityService;
use App\Services\HelperService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class RegistrationService
{
    private cityService $cityService;
    public function __construct(CityService $cityService)
    {
        $this->cityService = $cityService;
    }
    public function handle($request): void
    {
        $this->createUser($request);
    }

    private function createUser($request): void
    {
        $user = User::create([
            'name' => $request->name,
            'surname' => $request->surname,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if ($request->registration_type === 'driver') {
            $this->createDriver($user, $request);
            $this->sendEmailVerification($user);
        }

        if ($request->registration_type === 'sender') {
            $this->createSender($user);
            $this->sendEmailVerification($user);
        }

        if ($request->registration_type === 'drop_point') {
            $this->createDropPoint($user, $request);
        }
    }

    private function createDriver(User $user, $request): void
    {
        if ($this->checkDriversLicense()) {
            Driver::create([
                Driver::COL_USER_ID => $user->id,
                Driver::COL_DRIVER_LICENSE_NUMBER => $request->driver_license_number,
                Driver::COL_CAR_NUMBER => $request->car_number,
                Driver::COL_PERSONAL_CODE => $request->personal_code,
                Driver::COL_DRIVER_CODE => $this->generateUniqueCode($request->registration_type),
                Driver::COL_IS_DRIVER_LICENSE_VALID => true,
            ]);

            $user->assignRole('Driver');
        }
        //TODO:throw exception if drivers license isn't valid
    }

    private function createSender(User $user): void
    {
        Sender::create([
            'user_id' => $user->id
        ]);

        $user->assignRole('Sender');
    }

    private function checkDriversLicense(): bool
    {
        //TODO: add drivers license check
        return true;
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

    private function createDropPoint(User $user, $request): void
    {
        DropPoint::create([
            DropPoint::COL_USER_ID => $user->id,
            DropPoint::COL_TYPE => $request->type ?? DropPoint::TYPE_DROP_POINT,
            DropPoint::COL_CITY => $this->getCity($request->city),
            DropPoint::COL_ADDRESS => $request->address,
            DropPoint::COL_ZIP_CODE => $request->zip_code,
            DropPoint::COL_DROP_POINT_CODE => $this->generateUniqueCode($request->registration_type),
            DropPoint::COL_COORDINATES => $request->coordinates
        ]);

        $user->assignRole('DropPoint');
    }

    private function generateUniqueCode(string $type)
    {
        if ($type === 'driver') {
            return (new HelperService())->createADriverCode();
        }

        if ($type === 'drop_point') {
            return 'D'.now()->timestamp;
        }
    }

    private function getCity($city)
    {
        return $this->cityService->handle($city);
    }
}
