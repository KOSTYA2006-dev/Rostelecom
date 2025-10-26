<?php

use App\Http\Controllers\Admin\adminController;
use App\Http\Controllers\Auth\authController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;


Route::post('/register', [App\Http\Controllers\Auth\authController::class, 'register'])->name('register');
Route::post('login', [authController::class, 'login'])->name('login');
Route::get('login', [authController::class, 'index'])->name('login');
Route::post('logout', function () {
    auth()->logout();
    return redirect()->route('main');
})->name('logout');

// Создание администратора (только для неавторизованных пользователей)
Route::middleware('guest')->group(function () {
    Route::get('/admin/create', [App\Http\Controllers\Auth\authController::class, 'adminCreateForm'])->name('admin.create.form');
    Route::post('/admin/create', [App\Http\Controllers\Auth\authController::class, 'adminCreate'])->name('admin.create');
});

Route::prefix('admin')->middleware(['auth'])->group(function () {
    // Главная админ панель
    Route::get('/', function () {
        return view('admin.admin-panel-new');
    })->name('admin.index');
    Route::get('/dashboard', [adminController::class, 'dashboard'])->name('admin.dashboard');

    // Управление пользователями
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/pending', [\App\Http\Controllers\Admin\UserController::class, 'pending'])->name('admin.users.pending');
    Route::post('/users', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('admin.users.store');
    Route::get('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('admin.users.show');
    Route::put('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.destroy');
    Route::post('/users/{user}/activate', [\App\Http\Controllers\Admin\UserController::class, 'activate'])->name('admin.users.activate');
    Route::post('/users/{user}/update-role', [\App\Http\Controllers\Admin\UserController::class, 'updateRole'])->name('admin.users.update-role');
    Route::post('/users/{user}/block', [\App\Http\Controllers\Admin\UserController::class, 'block'])->name('admin.users.block');
    Route::post('/users/{user}/unblock', [\App\Http\Controllers\Admin\UserController::class, 'unblock'])->name('admin.users.unblock');
    Route::post('/users/{user}/change-password', [\App\Http\Controllers\Admin\UserController::class, 'changePassword'])->name('admin.users.change-password');

    // Системные настройки
    Route::get('/settings', [adminController::class, 'settings'])->name('admin.settings');
    Route::post('/settings/security', [adminController::class, 'updateSecuritySettings'])->name('admin.settings.security');
    Route::post('/settings/notifications', [adminController::class, 'updateNotificationSettings'])->name('admin.settings.notifications');
    Route::post('/settings/backup', [adminController::class, 'createBackup'])->name('admin.settings.backup');

    // Логи системы
    Route::get('/logs', [adminController::class, 'logs'])->name('admin.logs');
    Route::get('/logs/filter', [adminController::class, 'filterLogs'])->name('admin.logs.filter');
    
    // API для статистики
    Route::get('/api/stats', [adminController::class, 'getStats'])->name('admin.api.stats');
});

// Project routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\ProjectController::class, 'dashboard'])->name('project.dashboard');
    Route::post('/project/update', [\App\Http\Controllers\ProjectController::class, 'update'])->name('project.update');
    Route::get('/project/financial-data', [\App\Http\Controllers\ProjectController::class, 'getFinancialData'])->name('project.financial-data');
});

Route::prefix('analyst')->middleware(['auth', 'role:analyst'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Analyst\AnalystController::class, 'dashboard'])->name('analyst.dashboard');
    Route::get('/reports', [\App\Http\Controllers\Analyst\AnalystController::class, 'reportBuilder'])->name('analyst.reports');
    Route::post('/reports/generate', [\App\Http\Controllers\Analyst\AnalystController::class, 'generateReport'])->name('analyst.reports.generate');
    Route::get('/changes', [\App\Http\Controllers\Analyst\AnalystController::class, 'changesRegistry'])->name('analyst.changes');
    Route::post('/export', [\App\Http\Controllers\Analyst\AnalystController::class, 'export'])->name('analyst.export');
    Route::get('/api/dashboard-data', [\App\Http\Controllers\Analyst\AnalystController::class, 'getDashboardData'])->name('analyst.api.dashboard');
    Route::get('/api/extended-analytics', [\App\Http\Controllers\Analyst\AnalystController::class, 'getExtendedAnalytics'])->name('analyst.api.extended-analytics');
    Route::get('/api/project-indicators', [\App\Http\Controllers\Analyst\AnalystController::class, 'getProjectVisualIndicators'])->name('analyst.api.project-indicators');
    Route::get('/api/monthly-finances', [\App\Http\Controllers\Analyst\AnalystController::class, 'getMonthlyFinances'])->name('analyst.api.monthly-finances');
});

Route::prefix('user')->middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/history', [\App\Http\Controllers\UserController::class, 'getHistory'])->name('user.history');
});

// Reports page
Route::get('/reports', function () {
    return view('reports');
})->name('reports')->middleware(['auth']);

// Kanban board
Route::get('/kanban', function () {
    return view('kanban');
})->name('kanban')->middleware(['auth']);

// Calendar
Route::get('/calendar', function () {
    return view('calendar');
})->name('calendar')->middleware(['auth']);

// Settings
Route::get('/settings', function () {
    return view('settings');
})->name('settings')->middleware(['auth']);

// Projects Management
Route::get('/projects', function () {
    return view('projects-management');
})->name('projects')->middleware(['auth']);


// Main page route
Route::get('/', function () {
    return view('main');
})->name('main');
Route::get('/thank-you', function () {
    return view('thank-you');
})->name('thank-you');


Route::get('/test-email', function () {
    $user = \App\Models\User::first();
    $password = 'test123';

    Log::info('Test email sending to: '.$user->email);

    try {
        \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\UserActivatedEmail($user, $password));
        Log::info('Test email sent to: '.$user->email);
    } catch (\Exception $e) {
        Log::error('Test email failed: '.$e->getMessage());
    }

    return 'Test email done';
});
