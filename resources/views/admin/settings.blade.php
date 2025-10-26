<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ростелеком Бизнес - Системные настройки</title>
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
        <a href="{{ route('admin.settings') }}" class="nav-button active">
            <span class="button-text">Настройки</span>
        </a>
    </div>

    <!-- Системные настройки -->
    <section class="system-settings">
        <h2>Системные настройки</h2>
        <div class="settings-grid">
            <div class="setting-card">
                <h3>Настройки безопасности</h3>
                <form id="security-settings-form">
                    <div class="setting-item">
                        <label>Минимальная длина пароля:</label>
                        <input type="number" name="min_password_length" value="{{ $settings['min_password_length'] }}" class="form-control" style="width: 80px;" min="6" max="20">
                    </div>
                    <div class="setting-item">
                        <label>Блокировка после неудачных попыток:</label>
                        <input type="number" name="max_login_attempts" value="{{ $settings['max_login_attempts'] }}" class="form-control" style="width: 80px;" min="3" max="10">
                    </div>
                    <div class="setting-item">
                        <label>Время блокировки (минуты):</label>
                        <input type="number" name="lockout_duration" value="{{ $settings['lockout_duration'] }}" class="form-control" style="width: 80px;" min="5" max="120">
                    </div>
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                </form>
            </div>

            <div class="setting-card">
                <h3>Уведомления</h3>
                <form id="notification-settings-form">
                    <div class="setting-item">
                        <label>
                            <input type="checkbox" name="email_notifications" {{ $settings['email_notifications'] ? 'checked' : '' }}> Email уведомления
                        </label>
                    </div>
                    <div class="setting-item">
                        <label>
                            <input type="checkbox" name="sms_notifications" {{ $settings['sms_notifications'] ? 'checked' : '' }}> SMS уведомления
                        </label>
                    </div>
                    <div class="setting-item">
                        <label>
                            <input type="checkbox" name="push_notifications" {{ $settings['push_notifications'] ? 'checked' : '' }}> Push уведомления
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                </form>
            </div>

            <div class="setting-card">
                <h3>Резервное копирование</h3>
                <div class="setting-item">
                    <label>Последнее копирование:</label>
                    <span>{{ $settings['last_backup'] }}</span>
                </div>
                <div class="setting-item">
                    <label>Размер архива:</label>
                    <span>{{ $settings['backup_size'] }}</span>
                </div>
                <div class="setting-item">
                    <label>Следующее копирование:</label>
                    <span>{{ $settings['next_backup'] }}</span>
                </div>
                <button type="button" class="btn btn-secondary" id="create-backup-btn">Создать копию</button>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Сохранение настроек безопасности
    document.getElementById('security-settings-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('{{ route("admin.settings.security") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Настройки безопасности сохранены');
            } else {
                alert('Ошибка при сохранении настроек');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Ошибка при сохранении настроек');
        });
    });

    // Сохранение настроек уведомлений
    document.getElementById('notification-settings-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('{{ route("admin.settings.notifications") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Настройки уведомлений сохранены');
            } else {
                alert('Ошибка при сохранении настроек');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Ошибка при сохранении настроек');
        });
    });

    // Создание резервной копии
    document.getElementById('create-backup-btn').addEventListener('click', function() {
        if (confirm('Создать резервную копию? Это может занять некоторое время.')) {
            fetch('{{ route("admin.settings.backup") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Резервная копия создана успешно');
                } else {
                    alert('Ошибка при создании резервной копии: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ошибка при создании резервной копии');
            });
        }
    });
});
</script>

<script src="js/main.js"></script>
<script src="js/admin.js"></script>
</body>
</html>
