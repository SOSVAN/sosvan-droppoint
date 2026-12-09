<?php

namespace App\Http\Middleware;

use Closure;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

class JWTAuthentication
{
    public function handle($request, Closure $next)
    {
        try {
            JWTAuth::parseToken()->authenticate();
        } catch (\Exception $e) {
            if ($e instanceof TokenExpiredException) {
                $newToken = JWTAuth::parseToken()->refresh();
                return response()->json(['success'=>false, 'token'=>$newToken, 'status'=>'expired'], 200);
            } elseif ($e instanceof TokenInvalidException) {
                return response()->json(['success'=>false,'message'=>'token Invalid'], 401);
            } else {
                return response()->json(['success'=>false,'message'=>'token Not found'], 401);
            }
        }

        return $next($request);
    }
}
