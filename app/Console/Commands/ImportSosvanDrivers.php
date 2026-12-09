<?php

namespace App\Console\Commands;

use App\Models\Driver;
use App\Models\User;
use App\Services\HelperService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportSosvanDrivers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-drivers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    const ROLES = [
        2 => 'Driver',
    ];


    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->line('Importing drivers...');

        $users = DB::connection('sosvan_prod')->table('users')
            ->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
            ->where('model_has_roles.model_type', '=', 'App\Models\User')
            ->selectRaw('users.*, GROUP_CONCAT(model_has_roles.role_id) as roles')
            ->groupBy('users.id')
            ->get();

        foreach ($users as $user) {
            $roles = explode(',', $user->roles);
            if(in_array(2, $roles)) {
                $existing_user = User::where('email', $user->email)->first();
                if (!$existing_user) {
                    $usr = User::create([
                        'name' => (empty($user->first_name) ? '' : $user->first_name),
                        'surname' => (empty($user->last_name) ? '' : $user->last_name),
                        'email' => $user->email,
                        'expire_at' => $user->expire_at,
                        'phone' => $user->phone_prefix . $user->phone,
                        'password' => bcrypt($user->password),
                    ]);

                    $this->line('Imported: ' . $user->first_name . ' ' . $user->last_name . ' (' . $user->email . ')');

                    foreach ($roles as $role) {
                        if (isset(self::ROLES[$role])) {
                            $usr->assignRole(self::ROLES[$role]);
                        }
                    }


                    // creating a driver
                    Driver::create([
                        Driver::COL_USER_ID => $usr->id,
                        Driver::COL_DRIVER_CODE => (new HelperService())->createADriverCode(),
                        Driver::COL_DRIVER_LICENSE_NUMBER => '',
                        Driver::COL_CAR_NUMBER => '',
                        Driver::COL_PERSONAL_CODE => '',
                        Driver::COL_IS_DRIVER_LICENSE_VALID => 1,
                    ]);
                }
            }
        }

    }
}
