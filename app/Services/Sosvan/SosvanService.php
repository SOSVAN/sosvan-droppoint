<?php

namespace App\Services\Sosvan;

use App\Models\Driver;
use App\Models\User;
use App\Services\HelperService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class SosvanService {

    /**
     * @param $methodName
     * @param ...$args
     * @return void
     */
    public function __invoke($methodName, ...$args): void
    {
        Log::info($methodName);
    }


    /**
     * @param $data
     * @return mixed
     */
    public function createDriver($data): mixed
    {
        Log::info('Creating driver');
        Log::info($data);

        $user = User::create(array_merge($data, [
            User::COL_IS_EMAIL_VERIFIED => true,
        ]));



        Driver::create([
            'user_id' => $user->id,
            Driver::COL_DRIVER_CODE => (new HelperService())->createADriverCode(),
            Driver::COL_DRIVER_LICENSE_NUMBER => '',
            Driver::COL_CAR_NUMBER => '',
            Driver::COL_PERSONAL_CODE => '',
            Driver::COL_IS_DRIVER_LICENSE_VALID => 1,
        ]);

        $user->assignRole('Driver');

        return $user;
    }

    /**
     * Sukuria vairuotoją nehashuodami slaptažodžio.
     *
     * @param array $data
     * @return mixed
     * @throws \Exception
     */
    public function createDriverWithoutHash(array $data): mixed
    {
        Log::info('Creating driver without hashing password', $data);

        if (User::where(User::COL_EMAIl, $data['email'])->exists()) {
            throw new \InvalidArgumentException('Toks naudotojas jau egzistuoja');
        }

        $userData = [
            User::COL_NAME => $data['name'],
            User::COL_SURNAME => $data['surname'],
            User::COL_EMAIl => $data['email'],
            User::COL_PHONE => $data['phone'] ?? null,
            User::COL_PASSWORD => $data['password'],
            User::COL_IS_EMAIL_VERIFIED => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        DB::beginTransaction();

        try {
            $userId = DB::table('users')->insertGetId($userData);
            $user = User::findOrFail($userId);

            Driver::create([
                'user_id' => $user->id,
                Driver::COL_DRIVER_CODE => (new HelperService())->createADriverCode(),
                Driver::COL_DRIVER_LICENSE_NUMBER => '',
                Driver::COL_CAR_NUMBER => '',
                Driver::COL_PERSONAL_CODE => '',
                Driver::COL_IS_DRIVER_LICENSE_VALID => 1,
            ]);

            $user->assignRole('Driver');

            DB::commit();

            return $user;
        } catch (\Throwable $throwable) {
            DB::rollBack();
            Log::error('Failed to create driver without hash', [
                'error' => $throwable->getMessage(),
            ]);
            throw $throwable;
        }
    }

    /**
     * @param $email
     * @param $data
     * @return mixed
     * @throws \Exception
     */
    public function updateDriverById($email, $data): mixed
    {

        $user = User::where('email', $email)->first();
        if(!$user) {
            throw new \Exception('Toks naudotojas neegzistuoja');
        }

        Log::info('Driver ' . $email . ' Updated');

        $user->update(array_merge($data, [

        ]));

        return $user;
    }

    /**
     * @param $email
     * @return mixed
     * @throws \Exception
     */
    public function daleteDriverById($email): mixed
    {
        $user = User::where('email', $email)->first();
        if(!$user) {
            throw new \Exception('Toks naudotojas neegzistuoja');
        }


        $detail = $user;

        if($user->hasRole('Driver')) {
            $user->driver->delete();
        }


        $user->forceDelete();

        return $detail;
    }

    /**
     * Patvirtina vairuotojo el. paštą.
     *
     * @param string $email
     * @return mixed
     * @throws \Exception
     */
    public function verifyDriverEmail(string $email): mixed
    {
        $user = User::where(User::COL_EMAIl, $email)->first();

        if (!$user) {
            throw new \Exception('Toks naudotojas neegzistuoja');
        }

        if (!$user->is_email_verified || !$user->email_verified_at) {
            $user->update([
                User::COL_IS_EMAIL_VERIFIED => true,
                'email_verified_at' => now(),
            ]);
        }

        return $user->fresh();
    }
}
