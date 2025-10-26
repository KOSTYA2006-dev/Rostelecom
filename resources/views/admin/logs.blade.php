<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ростелеком Бизнес - Логи системы</title>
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
        <a href="{{ route('admin.logs') }}" class="nav-button active">
            <span class="button-text">Логи</span>
        </a>
    </div>

    <!-- Логи системы -->
    <section class="system-logs">
        <h2>Логи системы</h2>
        <div class="logs-container">
            <div class="log-filters">
                <select id="level-filter" class="form-control">
                    <option value="all">Все уровни</option>
                    <option value="error">Ошибки</option>
                    <option value="warning">Предупреждения</option>
                    <option value="info">Информация</option>
                </select>
                <input type="date" id="date-filter" class="form-control">
                <button class="btn" id="filter-logs-btn">Фильтровать</button>
                <button class="btn btn-secondary" id="refresh-logs-btn">Обновить</button>
            </div>
            <div class="logs-list" id="logs-list">
                @foreach($logs as $log)
                <div class="log-entry {{ $log['class'] }}">
                    <span class="log-time">{{ $log['time'] }}</span>
                    <span class="log-level">{{ $log['level'] }}</span>
                    <span class="log-message">{{ $log['message'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Фильтрация логов
    document.getElementById('filter-logs-btn').addEventListener('click', function() {
        const level = document.getElementById('level-filter').value;
        const date = document.getElementById('date-filter').value;
        
        fetch('{{ route("admin.logs.filter") }}', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                level: level,
                date: date
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateLogsList(data.logs);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });

    // Обновление логов
    document.getElementById('refresh-logs-btn').addEventListener('click', function() {
        location.reload();
    });

    function updateLogsList(logs) {
        const logsList = document.getElementById('logs-list');
        logsList.innerHTML = '';
        
        logs.forEach(log => {
            const logEntry = document.createElement('div');
            logEntry.className = `log-entry ${log.class}`;
            logEntry.innerHTML = `
                <span class="log-time">${log.time}</span>
                <span class="log-level">${log.level}</span>
                <span class="log-message">${log.message}</span>
            `;
            logsList.appendChild(logEntry);
        });
    }
});
</script>

<script src="js/main.js"></script>
<script src="js/admin.js"></script>
</body>
</html>
