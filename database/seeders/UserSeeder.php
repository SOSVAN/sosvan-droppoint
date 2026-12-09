<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Driver;
use App\Models\DropPoint;
use App\Models\Sender;
use App\Models\User;
use App\Services\HelperService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // sender
        $userGuest = User::factory()->create([
            'email' => 'test@test.app',
        ]);

        Sender::create([
            'user_id' => $userGuest->id
        ]);

        $userGuest->assignRole(['Guest', 'Sender']);

        // driver
        $driverUser = User::factory()->create([
            'email' => 'driver@test.app',
        ]);




        Driver::create([
            Driver::COL_USER_ID => $driverUser->id,
            Driver::COL_DRIVER_CODE => (new HelperService())->createADriverCode(),
            Driver::COL_DRIVER_LICENSE_NUMBER => 'a',
            Driver::COL_CAR_NUMBER => 'a',
            Driver::COL_PERSONAL_CODE => 'a',
            Driver::COL_IS_DRIVER_LICENSE_VALID => 1,
        ]);

        $driverUser->assignRole(['Driver']);

        // droppoint
        $droppointUser = User::factory()->create([
            'email' => 'droppoint@test.app',
        ]);
        $droppointUser->assignRole(['DropPoint']);

        DropPoint::create([
            DropPoint::COL_USER_ID => $droppointUser->id,
            DropPoint::COL_CITY => City::inRandomOrder()->first()->id,
            DropPoint::COL_DROP_POINT_CODE => Str::random(),
            DropPoint::COL_ADDRESS => 'addresas',
            DropPoint::COL_ZIP_CODE => 0562,
            DropPoint::COL_COORDINATES => json_encode([
                'latitude' => '27.20781',
                'longitude' => '49.63331',
            ]),
        ]);

        $droppointUser = User::factory()->create([
            'email' => 'droppoint2@test.app',
        ]);
        $droppointUser->assignRole(['DropPoint']);

        DropPoint::create([
            DropPoint::COL_USER_ID => $droppointUser->id,
            DropPoint::COL_CITY => City::inRandomOrder()->first()->id,
            DropPoint::COL_DROP_POINT_CODE => Str::random(),
            DropPoint::COL_ADDRESS => 'addresas',
            DropPoint::COL_ZIP_CODE => 0562,
            DropPoint::COL_COORDINATES => json_encode([
                'latitude' => '26.20781',
                'longitude' => '48.63331',
            ]),
        ]);

        // admin
        $adminUser = User::factory()->create([
            'email' => 'admin@test.app',
        ]);

        $adminUser->assignRole('Admin');
    }
}
