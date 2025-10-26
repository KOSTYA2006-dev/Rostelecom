<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ростелеком Бизнес - Управление пользователями</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/admin/admin-main.css">
    <link rel="stylesheet" href="./assets/css/header/header.css">
    <link rel="stylesheet" href="assets/css/user.css">
</head>
<body>
@include('header.header')

<div class="user-container">
    <div class="nav-buttons">
        <a href="{{ route('admin.index') }}" class="nav-button">
            <span class="button-text">Панель управления</span>
        </a>
        <a href="{{ route('admin.dashboard') }}" class="nav-button">
            <span class="button-text">Дашбоард</span>
        </a>
        <a href="{{ route('admin.users.index') }}" class="nav-button active">
            <span class="button-text">Пользователи</span>
        </a>
    </div>

    <section class="users-management">
        <h2>Управление пользователями</h2>
        <div class="users-toolbar">
            <div class="search-box">
                <input type="text" id="search-input" placeholder="Поиск пользователей..." class="form-control">
            </div>
            <div class="filters">
                <select id="role-filter" class="form-control">
                    <option value="">Все роли</option>
                    <option value="admin">Администратор</option>
                    <option value="analyst">Аналитик</option>
                    <option value="user">Пользователь</option>
                    <option value="pending">Ожидающие активации</option>
                </select>
                <select id="status-filter" class="form-control">
                    <option value="">Все статусы</option>
                    <option value="active">Активные</option>
                    <option value="blocked">Заблокированные</option>
                </select>
            </div>
            <button class="btn btn-primary" id="add-user-btn">+ Добавить пользователя</button>
        </div>
        
        <div class="users-grid" id="users-grid">
            @foreach($users as $user)
            <div class="user-card" data-user-id="{{ $user->id }}">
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
                        <button class="btn change-password-btn" data-user-id="{{ $user->id }}">Сменить пароль</button>
                    @else
                        <button class="btn btn-primary activate-user-btn" data-user-id="{{ $user->id }}">Активировать</button>
                    @endif
                    @if($user->id !== auth()->id())
                        <button class="btn btn-danger delete-user-btn" data-user-id="{{ $user->id }}">Удалить</button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </section>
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
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Поиск пользователей
    document.getElementById('search-input').addEventListener('input', function() {
        filterUsers();
    });

    // Фильтр по роли
    document.getElementById('role-filter').addEventListener('change', function() {
        filterUsers();
    });

    // Фильтр по статусу
    document.getElementById('status-filter').addEventListener('change', function() {
        filterUsers();
    });

    function filterUsers() {
        const search = document.getElementById('search-input').value.toLowerCase();
        const role = document.getElementById('role-filter').value;
        const status = document.getElementById('status-filter').value;
        
        // Здесь должна быть AJAX загрузка отфильтрованных пользователей
        // Для примера просто скрываем/показываем карточки
        const userCards = document.querySelectorAll('.user-card');
        userCards.forEach(card => {
            const name = card.querySelector('h3').textContent.toLowerCase();
            const userRole = card.querySelector('.user-role').textContent.toLowerCase();
            const userStatus = card.querySelector('.user-status').textContent.toLowerCase();
            
            let show = true;
            
            if (search && !name.includes(search)) show = false;
            if (role && !userRole.includes(role)) show = false;
            if (status && !userStatus.includes(status)) show = false;
            
            card.style.display = show ? 'block' : 'none';
        });
    }
});
</script>
</body>
</html>
