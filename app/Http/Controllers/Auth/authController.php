<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class authController extends Controller
{

    public function index()
    {
        return view('Auth.login');
    }
    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user) {
                throw ValidationException::withMessages([
                    'email' => ['Пользователь с таким email не найден.'],
                ]);
            }

            // Проверка на блокировку
            if ($user->isBlocked()) {
                throw ValidationException::withMessages([
                    'email' => ['Ваш аккаунт заблокирован. Обратитесь к администратору.'],
                ]);
            }

            // Проверка на ожидание активации
            if ($user->isPending()) {
                throw ValidationException::withMessages([
                    'email' => ['Ваш аккаунт ожидает активации администратором. Проверьте свою почту для получения пароля.'],
                ]);
            }

            // Проверяем пароль
            if (!Hash::check($request->password, $user->password)) {
                throw ValidationException::withMessages([
                    'password' => ['Неверный пароль.'],
                ]);
            }

            // Авторизуем пользователя
            Auth::login($user);
                $request->session()->regenerate();

            $redirectRoute = match($user->role) {
                'admin' => route('admin.index'),
                'analyst' => route('analyst.dashboard'),
                'user' => route('user.dashboard'),
                default => route('main')
            };

                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                    'redirect' => $redirectRoute
                ]);
            }

            return redirect()->intended($redirectRoute);
        } catch (ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $e->errors()
                ], 422);
            }
            
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 422);
            }
            
            return back()->withErrors(['email' => 'Ошибка входа: ' . $e->getMessage()])->withInput();
        }
    }


    public function register(Request $request)
    {
        try {
            $request->validate([
                'fio' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
            ]);

            $user = User::create([
                'fio' => $request->fio,
                'email' => $request->email,
                'password' => '', // Пароль будет установлен администратором
                'role' => null, // Ожидает назначения роли
                'is_blocked' => false,
            ]);

            \Log::info('User registered: ' . $user->email . ' (' . $user->fio . ')');

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Регистрация успешна! Ваш аккаунт ожидает активации администратором. После активации на указанную почту придет письмо с паролем для входа в систему.',
                    'user_email' => $user->email
                ]);
            }

            return redirect()->route('thank-you')->with([
                'success' => 'Регистрация успешна! Ваш аккаунт находится на модерации. После активации администратором на вашу почту придет письмо с паролем для входа в систему.'
            ]);

        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'errors' => $e->errors ?? null
                ], 422);
            }
            return back()->withErrors(['email' => 'Ошибка при регистрации: ' . $e->getMessage()])->withInput();
        }
    }

    // Форма создания администратора
    public function adminCreateForm()
    {
        return view('Auth.admin-create');
    }

    // Создание администратора
    public function adminCreate(Request $request)
    {
        try {
            $request->validate([
                'fio' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
                'role' => 'required|in:admin,analyst',
            ]);

            $user = User::create([
                'fio' => $request->fio,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Администратор успешно создан',
                    'redirect' => route('login')
                ]);
            }

            return redirect()->route('login')->with('success', 'Администратор успешно создан. Теперь вы можете войти в систему.');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'errors' => $e->errors ?? null
                ], 422);
            }
            throw $e;
        }
    }
}
