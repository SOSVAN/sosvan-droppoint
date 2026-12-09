<?php

namespace App\Services\UnregisteredUser;

use App\Models\Sender;
use App\Models\UnregisteredUser;

class CreateService
{
    public function handle($request)
    {
        return $this->create($request);
    }

    private function create($request)
    {
        $unregisteredUser = UnregisteredUser::create([
            UnregisteredUser::COL_NAME => $request->get('name'),
            UnregisteredUser::COL_SURNAME => $request->get('surname'),
            UnregisteredUser::COL_EMAIL => $request->get('email'),
            UnregisteredUser::COL_PHONE => $request->get('phone'),
        ]);

        $this->createSender($unregisteredUser);

        return $unregisteredUser;
    }

    private function createSender(UnregisteredUser $unregisteredUser): void
    {
        $sender = Sender::create([
            'unregistered_user_id' => $unregisteredUser->id
        ]);
    }
}
