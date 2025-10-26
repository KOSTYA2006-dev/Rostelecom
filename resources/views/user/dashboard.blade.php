<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ростелеком Бизнес - Дашбоард пользователя</title>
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
        <a href="{{ route('user.dashboard') }}" class="nav-button active">
            <span class="button-text">Дашбоард</span>
        </a>
        <a href="{{ route('main') }}" class="nav-button">
            <span class="button-text">На главную</span>
        </a>
    </div>

    <section class="dashboard-content">
        <h2>Добро пожаловать, {{ auth()->user()->fio }}!</h2>
        <p>Вы вошли в систему как <strong>Пользователь</strong></p>
        
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Личный кабинет</h3>
                <p>Доступ к личным данным и функциям</p>
            </div>
        </div>
        
        <div class="dashboard-actions">
            <a href="{{ route('main') }}" class="btn btn-primary">На главную</a>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn">Выйти</button>
            </form>
        </div>
    </section>
</div>

<script src="js/main.js"></script>
</body>
</html>
