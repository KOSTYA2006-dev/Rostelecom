<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Role
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();


        if ($user->isPending()) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Ваш аккаунт не активирован. Ожидайте активации администратором.');
        }


        if (!$user->hasAccess($role)) {
            abort(403, 'Недостаточно прав для доступа к этой странице.');
        }

        return $next($request);
    }
}
