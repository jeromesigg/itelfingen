<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ClockToken
{
    /**
     * Prüft den Token der Ulanzi-Uhr (Header "Authorization: Bearer …").
     *
     * Eigener Token, damit die Uhr nicht den API-Token für Kalender und Telefonanlage kennt.
     * Ohne CLOCK_TOKEN in der Konfiguration ist der Endpunkt gesperrt.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = (string) config('app.clock_token');

        if ($token === '' || ! hash_equals($token, (string) $request->bearerToken())) {
            return response()->json('Token is not valid', 401);
        }

        return $next($request);
    }
}
