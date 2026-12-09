<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\UpdatePasswordRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ChangePasswordController extends Controller
{
    public function passwordResetProcess(UpdatePasswordRequest $request){
        return $this->updatePasswordRow($request)->count() > 0 ? $this->resetPassword($request) : $this->tokenNotFoundError();
    }

    private function updatePasswordRow($request){
        return DB::table('password_reset_tokens')->where([
            'email' => $request->email,
            'token' => $request->resetToken
        ]);
    }

    private function tokenNotFoundError() {
        return response()->json([
            'error' => 'Either your email or token is wrong.'
        ],401);
    }

    private function resetPassword($request) {
        $userData = User::whereEmail($request->email)->first();
        $userData->update([
            'password'=>bcrypt($request->password)
        ]);
        $this->updatePasswordRow($request)->delete();

        return response()->json([
            'data'=>'Password has been updated.'
        ],200);
    }
}
