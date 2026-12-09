<?php

namespace App\Services\User;
use Illuminate\Support\Str;

class DeleteService
{
    public function handle($user): void
    {
        $this->deleteUser($user);
    }

    private function deleteUser($user): void
    {
        // Rename email before deletion to avoid conflicts
        $originalEmail = $user->email;
        $newEmail = $originalEmail . '_deleted_at_' . Str::random(4);

        
        $user->update(['email' => $newEmail]);

        if($user->hasRole('Driver')) {
            $user->driver->delete();
        }

        $user->forceDelete();
    }
}
