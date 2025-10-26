<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ростелеком Бизнес - Админ панель</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

{{--    <link rel="stylesheet" href="css/syle.css">--}}
{{--    <link rel="stylesheet" href="css/user.css">--}}

    <link rel="stylesheet" href="./assets/css/admin/admin-main.css">
    <link rel="stylesheet" href="./assets/css/header/header.css">
    <link rel="stylesheet" href="assets/css/user.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
@include('header.header')

<div class="user-container">
    <div class="nav-buttons">
        <a href="{{ route('admin.index') }}" class="nav-button active">
            <span class="button-text">Панель управления</span>
        </a>
        <a href="{{ route('admin.dashboard') }}" class="nav-button">
            <span class="button-text">Дашбоард</span>
        </a>
        <a href="{{ route('admin.users.index') }}" class="nav-button">
            <span class="button-text">Пользователи</span>
        </a>
        <a href="{{ route('admin.settings') }}" class="nav-button">
            <span class="button-text">Настройки</span>
        </a>
        <a href="{{ route('admin.logs') }}" class="nav-button">
            <span class="button-text">Логи</span>
        </a>
    </div>


    <section class="users-management">
        <h2>Управление пользователями</h2>
        <div class="users-toolbar">
            <div class="search-box">
                <input type="text" placeholder="Поиск пользователей..." class="form-control">
            </div>
            <div class="filters">
                <select class="form-control">
                    <option>Все роли</option>
                    <option>Администратор</option>
                    <option>Менеджер</option>
                    <option>Пользователь</option>
                </select>
                <select class="form-control">
                    <option>Все статусы</option>
                    <option>Активные</option>
                    <option>Заблокированные</option>
                </select>
            </div>
            <button class="btn btn-primary" id="add-user-btn">+ Добавить пользователя</button>
        </div>
        <div class="users-grid">
            @foreach($users->take(6) as $user)
            <div class="user-card">
                <div class="user-header">
                    <div class="user-avatar">{{ substr($user->fio, 0, 2) }}</div>
                    <div class="user-info">
                        <h3>{{ $user->fio }}</h3>
                        <span class="user-role role-{{ $user->role ?? 'pending' }}">
                            @if($user->role)
                                @switch($user->role)
                                    @case('admin') Администратор @break
                                    @case('analyst') Аналитик @break
                                    @case('user') Пользователь @break
                                    @default {{ $user->role }}
                                @endswitch
                            @else
                                Ожидает активации
                            @endif
                        </span>
                    </div>
                    <div class="user-status {{ $user->is_blocked ? 'status-blocked' : 'status-active' }}">
                        {{ $user->is_blocked ? 'Заблокирован' : ($user->role ? 'Активен' : 'Ожидает') }}
                    </div>
                </div>
                <div class="user-details">
                    <div class="detail-item">
                        <label>Email:</label>
                        <span>{{ $user->email }}</span>
                    </div>
                    <div class="detail-item">
                        <label>Последнее обновление:</label>
                        <span>{{ $user->updated_at->diffForHumans() }}</span>
                    </div>
                    <div class="detail-item">
                        <label>Создан:</label>
                        <span>{{ $user->created_at->format('d.m.Y') }}</span>
                    </div>
                </div>
                <div class="user-actions">
                    @if($user->role)
                        <button class="btn btn-secondary edit-user-btn" data-user-id="{{ $user->id }}">Редактировать</button>
                        @if($user->is_blocked)
                            <button class="btn unblock-user-btn" data-user-id="{{ $user->id }}">Разблокировать</button>
                        @else
                            <button class="btn block-user-btn" data-user-id="{{ $user->id }}">Заблокировать</button>
                        @endif
                    @else
                        <button class="btn btn-primary activate-user-btn" data-user-id="{{ $user->id }}">Активировать</button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Системные настройки -->
    <section class="system-settings">
        <h2>Системные настройки</h2>
        <div class="settings-grid">
            <div class="setting-card">
                <h3>Настройки безопасности</h3>
                <div class="setting-item">
                    <label>Минимальная длина пароля:</label>
                    <input type="number" value="8" class="form-control" style="width: 80px;">
                </div>
                <div class="setting-item">
                    <label>Блокировка после неудачных попыток:</label>
                    <input type="number" value="5" class="form-control" style="width: 80px;">
                </div>
                <div class="setting-item">
                    <label>Время блокировки (минуты):</label>
                    <input type="number" value="30" class="form-control" style="width: 80px;">
                </div>
                <button class="btn btn-primary">Сохранить</button>
            </div>

            <div class="setting-card">
                <h3>Уведомления</h3>
                <div class="setting-item">
                    <label>
                        <input type="checkbox" checked> Email уведомления
                    </label>
                </div>
                <div class="setting-item">
                    <label>
                        <input type="checkbox" checked> SMS уведомления
                    </label>
                </div>
                <div class="setting-item">
                    <label>
                        <input type="checkbox"> Push уведомления
                    </label>
                </div>
                <button class="btn btn-primary">Сохранить</button>
            </div>

            <div class="setting-card">
                <h3>Резервное копирование</h3>
                <div class="setting-item">
                    <label>Последнее копирование:</label>
                    <span>Сегодня, 03:00</span>
                </div>
                <div class="setting-item">
                    <label>Размер архива:</label>
                    <span>2.4 ГБ</span>
                </div>
                <div class="setting-item">
                    <label>Следующее копирование:</label>
                    <span>Завтра, 03:00</span>
                </div>
                <button class="btn btn-secondary">Создать копию</button>
            </div>
        </div>
    </section>

    <!-- Логи системы -->
    <section class="system-logs">
        <h2>Логи системы</h2>
        <div class="logs-container">
            <div class="log-filters">
                <select class="form-control">
                    <option>Все уровни</option>
                    <option>Ошибки</option>
                    <option>Предупреждения</option>
                    <option>Информация</option>
                </select>
                <input type="date" class="form-control">
                <button class="btn">Фильтровать</button>
            </div>
            <div class="logs-list">
                <div class="log-entry log-error">
                    <span class="log-time">14:32:15</span>
                    <span class="log-level">ERROR</span>
                    <span class="log-message">Ошибка подключения к базе данных</span>
                </div>
                <div class="log-entry log-warning">
                    <span class="log-time">14:28:42</span>
                    <span class="log-level">WARN</span>
                    <span class="log-message">Высокая нагрузка на сервер</span>
                </div>
                <div class="log-entry log-info">
                    <span class="log-time">14:25:18</span>
                    <span class="log-level">INFO</span>
                    <span class="log-message">Пользователь Иван Петров вошел в систему</span>
                </div>
                <div class="log-entry log-info">
                    <span class="log-time">14:20:33</span>
                    <span class="log-level">INFO</span>
                    <span class="log-message">Создан новый проект "Цифровизация"</span>
                </div>
            </div>
        </div>
    </section>
    </main>
</div>

<!-- Модальное окно добавления пользователя -->
<div id="user-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Добавить пользователя</h2>
            <span class="close">&times;</span>
        </div>
        <form id="user-form">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">ФИО</label>
                    <input type="text" name="fio" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Роль</label>
                    <select name="role" class="form-control" required>
                        <option value="">Выберите роль</option>
                        <option value="admin">Администратор</option>
                        <option value="analyst">Аналитик</option>
                        <option value="user">Пользователь</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Пароль</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Подтверждение пароля</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <div class="form-actions">
                <button type="button" class="btn close-modal">Отмена</button>
                <button type="submit" class="btn btn-primary">Создать</button>
            </div>
        </form>
    </div>
</div>

<!-- Модальное окно редактирования пользователя -->
<div id="edit-user-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Редактировать пользователя</h2>
            <span class="close">&times;</span>
        </div>
        <form id="edit-user-form">
            <input type="hidden" name="user_id" id="edit-user-id">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">ФИО</label>
                    <input type="text" name="fio" id="edit-fio" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="edit-email" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Роль</label>
                <select name="role" id="edit-role" class="form-control" required>
                    <option value="admin">Администратор</option>
                    <option value="analyst">Аналитик</option>
                    <option value="user">Пользователь</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="button" class="btn close-modal">Отмена</button>
                <button type="submit" class="btn btn-primary">Сохранить</button>
            </div>
        </form>
    </div>
</div>

<!-- Модальное окно смены пароля -->
<div id="change-password-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Сменить пароль</h2>
            <span class="close">&times;</span>
        </div>
        <form id="change-password-form">
            <input type="hidden" name="user_id" id="change-password-user-id">
            <div class="form-group">
                <label class="form-label">Новый пароль</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Подтверждение пароля</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <div class="form-actions">
                <button type="button" class="btn close-modal">Отмена</button>
                <button type="submit" class="btn btn-primary">Изменить</button>
            </div>
        </form>
    </div>
</div>

<!-- Модальное окно активации пользователя -->
<div id="activate-user-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Активировать пользователя</h2>
            <span class="close">&times;</span>
        </div>
        <form id="activate-user-form">
            <input type="hidden" name="user_id" id="activate-user-id">
            <div class="form-group">
                <label class="form-label">Роль</label>
                <select name="role" class="form-control" required>
                    <option value="user">Пользователь</option>
                    <option value="analyst">Аналитик</option>
                    <option value="admin">Администратор</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="button" class="btn close-modal">Отмена</button>
                <button type="submit" class="btn btn-primary">Активировать</button>
            </div>
        </form>
    </div>
</div>

<script src="js/main.js"></script>
<script src="js/admin.js"></script>
</body>
</html>
