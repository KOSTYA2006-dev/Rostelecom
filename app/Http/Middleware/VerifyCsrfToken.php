<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Исключения из CSRF проверки
    ];

    /**
     * Determine if the session and input CSRF tokens match.
     *
     * @param \Illuminate\Http\Request $request
     * @return bool
     */
    public function tokensMatch($request)
    {
        $token = $request->input('_token') ?: $request->header('X-CSRF-TOKEN');

        if (!$token && $request->hasHeader('X-CSRF-TOKEN')) {
            $token = $request->header('X-CSRF-TOKEN');
        }

        if (!$token) {
            return false;
        }

        $sessionToken = $request->session()->token();

        return hash_equals($sessionToken, $token);
    }
}

