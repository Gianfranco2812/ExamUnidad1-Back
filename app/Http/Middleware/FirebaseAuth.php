<?php

namespace App\Http\Middleware;

use Closure;
use Kreait\Firebase\Auth as FirebaseAuthService;
use Illuminate\Http\Request;

class FirebaseAuth
{
    protected $auth;

    public function __construct(FirebaseAuthService $auth)
    {
        $this->auth = $auth;
    }

    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['error' => 'Token no encontrado'], 401);
        }

        try {
            $verifiedIdToken = $this->auth->verifyIdToken($token);
            $request->attributes->set('firebase_user', $verifiedIdToken->claims());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Token inválido'], 401);
        }

        return $next($request);
    }
}
