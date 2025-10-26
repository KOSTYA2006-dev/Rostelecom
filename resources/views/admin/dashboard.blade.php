<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ростелеком Бизнес - Админ дашбоард</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/admin/admin-main.css">
    <link rel="stylesheet" href="./assets/css/header/header.css">
    <link rel="stylesheet" href="./assets/css/user.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
@include('header.header')

<div class="user-container">
    <div class="nav-buttons">
        <a href="{{ route('admin.index') }}" class="nav-button">
            <span class="button-text">Панель управления</span>
        </a>
        <a href="{{ route('admin.dashboard') }}" class="nav-button active">
            <span class="button-text">Дашбоард</span>
        </a>
        <a href="{{ route('admin.users.index') }}" class="nav-button">
            <span class="button-text">Пользователи</span>
        </a>
    </div>

    <!-- Статистика -->
    <section class="dashboard-stats">
        <h2>Общая статистика</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-content">
                    <h3>{{ $stats['total_users'] }}</h3>
                    <p>Всего пользователей</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⏳</div>
                <div class="stat-content">
                    <h3>{{ $stats['pending_users'] }}</h3>
                    <p>Ожидают активации</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-content">
                    <h3>{{ $stats['active_users'] }}</h3>
                    <p>Активных пользователей</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👑</div>
                <div class="stat-content">
                    <h3>{{ $stats['admin_users'] }}</h3>
                    <p>Администраторов</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-content">
                    <h3>{{ $stats['analyst_users'] }}</h3>
                    <p>Аналитиков</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👤</div>
                <div class="stat-content">
                    <h3>{{ $stats['regular_users'] }}</h3>
                    <p>Обычных пользователей</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Графики -->
    <section class="dashboard-charts">
        <div class="charts-grid">
            <div class="chart-card">
                <h3>Распределение ролей</h3>
                <canvas id="rolesChart"></canvas>
            </div>
            <div class="chart-card">
                <h3>Активность пользователей</h3>
                <canvas id="activityChart"></canvas>
            </div>
        </div>
    </section>

    <!-- Последние пользователи -->
    <section class="recent-users">
        <h2>Последние зарегистрированные пользователи</h2>
        <div class="users-list">
            @foreach($recentUsers as $user)
            <div class="user-item">
                <div class="user-avatar">{{ substr($user->fio, 0, 2) }}</div>
                <div class="user-info">
                    <h4>{{ $user->fio }}</h4>
                    <p>{{ $user->email }}</p>
                    <span class="user-role role-{{ $user->role }}">
                        @switch($user->role)
                            @case('admin') Администратор @break
                            @case('analyst') Аналитик @break
                            @case('user') Пользователь @break
                        @endswitch
                    </span>
                </div>
                <div class="user-date">
                    {{ $user->updated_at->diffForHumans() }}
                </div>
            </div>
            @endforeach
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // График распределения ролей
    const rolesCtx = document.getElementById('rolesChart').getContext('2d');
    new Chart(rolesCtx, {
        type: 'doughnut',
        data: {
            labels: ['Администраторы', 'Аналитики', 'Пользователи'],
            datasets: [{
                data: [{{ $stats['admin_users'] }}, {{ $stats['analyst_users'] }}, {{ $stats['regular_users'] }}],
                backgroundColor: [
                    '#FF6384',
                    '#36A2EB',
                    '#FFCE56'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    // График активности (примерные данные)
    const activityCtx = document.getElementById('activityChart').getContext('2d');
    new Chart(activityCtx, {
        type: 'line',
        data: {
            labels: ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'],
            datasets: [{
                label: 'Активные пользователи',
                data: [12, 19, 3, 5, 2, 3, 8],
                borderColor: '#36A2EB',
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>

<script src="js/main.js"></script>
<script src="js/admin.js"></script>
</body>
</html>
