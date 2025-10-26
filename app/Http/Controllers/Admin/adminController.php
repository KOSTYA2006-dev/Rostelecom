<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class adminController extends Controller
{
    public function __construct()
    {
        // Middleware теперь применяется в маршрутах
    }

    public function index()
    {
        // Проверяем, что пользователь авторизован и является админом
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Необходимо войти в систему.');
        }

        $user = auth()->user();
        
        // Проверяем, что пользователь не заблокирован
        if ($user->isBlocked()) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Ваш аккаунт заблокирован.');
        }

        // Проверяем, что пользователь активирован
        if ($user->isPending()) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Ваш аккаунт ожидает активации администратором.');
        }

        // Проверяем роль администратора
        if (!$user->isAdmin()) {
            return redirect()->route('main')->with('error', 'У вас нет прав доступа к административной панели.');
        }

        $users = User::all();
        $pendingUsers = User::whereNull('role')->count();
        $activeUsers = User::whereNotNull('role')->count();
        $recentLogins = User::whereNotNull('role')
            ->where('updated_at', '>=', Carbon::now()->subDays(7))
            ->count();

        return view('admin.admin-panel', compact('users', 'pendingUsers', 'activeUsers', 'recentLogins'));
    }

    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'pending_users' => User::whereNull('role')->count(),
            'active_users' => User::whereNotNull('role')->count(),
            'admin_users' => User::where('role', 'admin')->count(),
            'analyst_users' => User::where('role', 'analyst')->count(),
            'regular_users' => User::where('role', 'user')->count(),
        ];

        $recentUsers = User::whereNotNull('role')
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentUsers'));
    }

    public function settings()
    {
        $settings = [
            'min_password_length' => 8,
            'max_login_attempts' => 5,
            'lockout_duration' => 30,
            'email_notifications' => true,
            'sms_notifications' => true,
            'push_notifications' => false,
            'last_backup' => 'Сегодня, 03:00',
            'backup_size' => '2.4 ГБ',
            'next_backup' => 'Завтра, 03:00',
        ];

        return view('admin.settings', compact('settings'));
    }

    public function updateSecuritySettings(Request $request)
    {
        $request->validate([
            'min_password_length' => 'required|integer|min:6|max:20',
            'max_login_attempts' => 'required|integer|min:3|max:10',
            'lockout_duration' => 'required|integer|min:5|max:120',
        ]);

        // Здесь можно сохранить настройки в базу данных или конфигурационный файл
        // Для примера просто возвращаем успех

        return response()->json([
            'success' => true,
            'message' => 'Настройки безопасности обновлены'
        ]);
    }

    public function updateNotificationSettings(Request $request)
    {
        $request->validate([
            'email_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
            'push_notifications' => 'boolean',
        ]);

        // Здесь можно сохранить настройки уведомлений

        return response()->json([
            'success' => true,
            'message' => 'Настройки уведомлений обновлены'
        ]);
    }

    public function createBackup()
    {
        try {
            // Здесь должна быть логика создания резервной копии
            // Для примера просто логируем
            Log::info('Backup created by admin: ' . auth()->user()->email);

            return response()->json([
                'success' => true,
                'message' => 'Резервная копия создана успешно'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при создании резервной копии: ' . $e->getMessage()
            ], 500);
        }
    }

    public function logs()
    {
        $logs = $this->getSystemLogs();
        return view('admin.logs', compact('logs'));
    }

    public function filterLogs(Request $request)
    {
        $level = $request->get('level', 'all');
        $date = $request->get('date');

        $logs = $this->getSystemLogs($level, $date);

        return response()->json([
            'success' => true,
            'logs' => $logs
        ]);
    }

    private function getSystemLogs($level = 'all', $date = null)
    {
        // Здесь должна быть логика получения логов из файлов или базы данных
        // Для примера возвращаем статичные данные
        $sampleLogs = [
            [
                'time' => '14:32:15',
                'level' => 'ERROR',
                'message' => 'Ошибка подключения к базе данных',
                'class' => 'log-error'
            ],
            [
                'time' => '14:28:42',
                'level' => 'WARN',
                'message' => 'Высокая нагрузка на сервер',
                'class' => 'log-warning'
            ],
            [
                'time' => '14:25:18',
                'level' => 'INFO',
                'message' => 'Пользователь Иван Петров вошел в систему',
                'class' => 'log-info'
            ],
            [
                'time' => '14:20:33',
                'level' => 'INFO',
                'message' => 'Создан новый проект "Цифровизация"',
                'class' => 'log-info'
            ],
        ];

        if ($level !== 'all') {
            $sampleLogs = array_filter($sampleLogs, function($log) use ($level) {
                return strtolower($log['level']) === strtolower($level);
            });
        }

        return $sampleLogs;
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Пользователь успешно удален'
        ]);
    }

    public function changePassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Пароль успешно изменен'
        ]);
    }

    public function pending()
    {
        $users = User::whereNull('role')->get();
        return view('admin.users.pending', compact('users'));
    }

    public function activate(User $user)
    {
        $password = Str::password(12);

        $user->update([
            'password' => Hash::make($password),
            'role' => request('role', 'user'),
        ]);

        Mail::to($user->email)->send(new \App\Mail\UserActivatedEmail($user, $password));

        return redirect()->back()->with('success', 'Пользователь активирован. Пароль отправлен на email.');
    }

    public function getStats(Request $request)
    {
        try {
            $stats = [
                'total_users' => User::count(),
                'pending_users' => User::whereNull('role')->count(),
                'active_users' => User::whereNotNull('role')->where('is_blocked', false)->count(),
                'blocked_users' => User::where('is_blocked', true)->count(),
                'admin_users' => User::where('role', 'admin')->count(),
                'analyst_users' => User::where('role', 'analyst')->count(),
                'regular_users' => User::where('role', 'user')->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении статистики: ' . $e->getMessage()
            ], 500);
        }
    }
}
