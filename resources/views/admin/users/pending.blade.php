<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ростелеком Бизнес - Пользователи ожидающие активации</title>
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
        <a href="{{ route('admin.users.index') }}" class="nav-button">
            <span class="button-text">Пользователи</span>
        </a>
        <a href="{{ route('admin.users.pending') }}" class="nav-button active">
            <span class="button-text">Ожидающие активации</span>
        </a>
    </div>

    <section class="users-management">
        <h2>Пользователи ожидающие активации</h2>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($users->count() > 0)
            <div class="users-grid">
                @foreach($users as $user)
                <div class="user-card">
                    <div class="user-header">
                        <div class="user-avatar">{{ substr($user->fio, 0, 2) }}</div>
                        <div class="user-info">
                            <h3>{{ $user->fio }}</h3>
                            <span class="user-role role-pending">Ожидает активации</span>
                        </div>
                        <div class="user-status status-pending">Ожидает</div>
                    </div>
                    <div class="user-details">
                        <div class="detail-item">
                            <label>Email:</label>
                            <span>{{ $user->email }}</span>
                        </div>
                        <div class="detail-item">
                            <label>Зарегистрирован:</label>
                            <span>{{ $user->created_at->format('d.m.Y H:i') }}</span>
                        </div>
                        <div class="detail-item">
                            <label>Статус:</label>
                            <span>Ожидает назначения роли</span>
                        </div>
                    </div>
                    <div class="user-actions">
                        <form method="POST" action="{{ route('admin.users.activate', $user) }}" style="display: inline;">
                            @csrf
                            <div class="form-group">
                                <label>Назначить роль:</label>
                                <select name="role" class="form-control" required>
                                    <option value="user">Пользователь</option>
                                    <option value="analyst">Аналитик</option>
                                    <option value="admin">Администратор</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Активировать</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <h3>Нет пользователей ожидающих активации</h3>
                <p>Все пользователи активированы</p>
            </div>
        @endif
    </section>
</div>

<script src="js/main.js"></script>
<script src="js/admin.js"></script>
</body>
</html>
