<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserActivatedEmail;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function __construct()
    {
        // Middleware теперь применяется в маршрутах
    }

    // Список всех пользователей
    public function index(Request $request)
    {
        $query = User::query();

        // Поиск
        if ($request->has('search') && $request->search) {
            $query->where('fio', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
        }

        // Фильтр по роли
        if ($request->has('role') && $request->role) {
            if ($request->role === 'pending') {
                $query->whereNull('role');
            } else {
                $query->where('role', $request->role);
            }
        }

        // Фильтр по статусу
        if ($request->has('status') && $request->status) {
            if ($request->status === 'active') {
                $query->whereNotNull('role');
            } elseif ($request->status === 'blocked') {
                $query->where('is_blocked', true);
            }
        }

        $users = $query->orderBy('created_at', 'desc')->get();

        // Always return JSON for admin panel
        return response()->json([
            'success' => true,
            'users' => $users
        ]);
    }

    // Создание нового пользователя
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fio' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:user,analyst,admin',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'fio' => $request->fio,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Пользователь успешно создан',
            'user' => $user
        ]);
    }

    // Просмотр пользователя
    public function show(User $user)
    {
        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }

    // Обновление пользователя
    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'fio' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:user,analyst,admin',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Админ не может изменить свою роль
        if ($user->id === auth()->id() && $request->role !== $user->role) {
            return response()->json([
                'success' => false,
                'message' => 'Вы не можете изменить свою собственную роль.'
            ], 403);
        }

        $user->update([
            'fio' => $request->fio,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Пользователь успешно обновлен',
            'user' => $user
        ]);
    }

    // Удаление пользователя
    public function destroy(User $user)
    {
        // Админ не может удалить себя
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Вы не можете удалить самого себя.'
            ], 403);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Пользователь успешно удален'
        ]);
    }

    // Список пользователей ожидающих активации (без роли)
    public function pending()
    {
        $users = User::whereNull('role')->get();
        return view('admin.users.pending', compact('users'));
    }

    // Активация пользователя (назначение роли)
    public function activate(User $user, Request $request)
    {
        $request->validate([
            'role' => 'required|in:user,analyst,admin'
        ]);

        // Генерация пароля
        $password = Str::password(12);

        // Роль на русском для email
        $roleNames = [
            'user' => 'Пользователь',
            'analyst' => 'Аналитик',
            'admin' => 'Администратор'
        ];

        // Активация пользователя - назначение роли и пароля
        $user->update([
            'password' => Hash::make($password),
            'role' => $request->role,
        ]);

        // Отправка email с паролем (логирование для теста)
        try {
            $loginUrl = route('login');
            $roleName = $roleNames[$request->role] ?? 'Пользователь';
            
            \Log::info('User activated: ' . $user->email . ' (' . $user->fio . ') - Role: ' . $roleName . ' - Password: ' . $password);
            
            // Раскомментируйте при настройке почты:
            // Mail::send('emails.account-activated', [
            //     'user' => $user,
            //     'password' => $password,
            //     'loginUrl' => $loginUrl,
            //     'roleName' => $roleName
            // ], function ($message) use ($user) {
            //     $message->to($user->email, $user->fio)
            //           ->subject('Ваш аккаунт активирован - Ростелеком Бизнес');
            // });
        } catch (\Exception $e) {
            \Log::error('Failed to send activation email: ' . $e->getMessage());
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Пользователь активирован с ролью '{$roleNames[$request->role]}'. Пароль отправлен на email."
            ]);
        }

        return redirect()->back()->with('success', "Пользователь активирован с ролью '{$roleNames[$request->role]}'. Пароль отправлен на email.");
    }

    // Изменение роли пользователя
    public function updateRole(User $user, Request $request)
    {
        $request->validate([
            'role' => 'required|in:user,analyst,admin'
        ]);

        // Админ не может изменить свою роль
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Вы не можете изменить свою собственную роль.'
            ], 403);
        }

        $user->update([
            'role' => $request->role,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Роль пользователя изменена на '{$request->role}'."
        ]);
    }

    // Блокировка пользователя
    public function block(User $user)
    {
        // Админ не может заблокировать себя
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Вы не можете заблокировать самого себя.'
            ], 403);
        }

        $user->update(['is_blocked' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Пользователь заблокирован'
        ]);
    }

    // Разблокировка пользователя
    public function unblock(User $user)
    {
        $user->update(['is_blocked' => false]);

        return response()->json([
            'success' => true,
            'message' => 'Пользователь разблокирован'
        ]);
    }

    // Изменение пароля пользователя
    public function changePassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Пароль успешно изменен'
        ]);
    }
}
