<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Необходимо войти в систему.'], 401);
            }
            return redirect()->route('login')->with('error', 'Необходимо войти в систему.');
        }

        $user = auth()->user();

        // Проверяем, что пользователь не заблокирован
        if ($user->isBlocked()) {
            auth()->logout();
            if ($request->ajax()) {
                return response()->json(['error' => 'Ваш аккаунт заблокирован.'], 403);
            }
            return redirect()->route('login')->with('error', 'Ваш аккаунт заблокирован.');
        }

        // Проверяем, что пользователь активирован
        if ($user->isPending()) {
            auth()->logout();
            if ($request->ajax()) {
                return response()->json(['error' => 'Ваш аккаунт ожидает активации администратором.'], 403);
            }
            return redirect()->route('login')->with('error', 'Ваш аккаунт ожидает активации администратором.');
        }

        // Проверяем роль администратора
        if (!$user->isAdmin()) {
            if ($request->ajax()) {
                return response()->json(['error' => 'У вас нет прав доступа к административной панели.'], 403);
            }
            return redirect()->route('main')->with('error', 'У вас нет прав доступа к административной панели.');
        }

        return $next($request);
    }
}
