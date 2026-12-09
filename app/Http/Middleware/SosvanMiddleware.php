<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Log;
use Symfony\Component\HttpFoundation\Response;

class SosvanMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(!$request->hasHeader('ApiKey')) {
            Log::info('Neturi rakto DROPPOINT: ' . $request->header('ApiKey'));
            return \response()->json(array(
                'status' => 'error',
                'message' => 'Prašome nurodyti raktą ',
            ));
        }

        if($request->header('ApiKey') !== env('SOSVAN_API_SECRET')) {
            Log::info('Netinakamas raktas DROPPOINT: ' . $request->header('ApiKey'));
            return response()->json(array(
                'status' => 'error',
                'message' => 'API raktas yra netinkamas.',
            ));
        }

        return $next($request);
    }
}
