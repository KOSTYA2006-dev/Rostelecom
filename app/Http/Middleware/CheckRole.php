<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if ($user->isBlocked()) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Ваш аккаунт заблокирован.');
        }

        if ($user->isPending()) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Ваш аккаунт не активирован. Ожидайте активации администратором.');
        }

        if (!$user->hasAccess($role)) {
            abort(403, 'Недостаточно прав доступа.');
        }

        return $next($request);
    }
}
