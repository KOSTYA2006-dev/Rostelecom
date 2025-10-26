<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ростелеком Бизнес - Настройки</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-purple: #8b5cf6;
            --primary-orange: #f97316;
            --primary-blue: #3b82f6;
            --primary-green: #10b981;
            --primary-red: #ef4444;
            --primary-yellow: #f59e0b;
            --dark-bg: #0f172a;
            --card-bg: #1e293b;
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --gradient-primary: linear-gradient(135deg, var(--primary-purple), var(--primary-orange));
            --gradient-secondary: linear-gradient(135deg, var(--primary-blue), var(--primary-green));
            --shadow-lg: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --shadow-xl: 0 35px 60px -12px rgba(0, 0, 0, 0.35);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark-bg);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Header */
        .header {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-buttons {
            display: flex;
            gap: 1rem;
        }

        .nav-button {
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-button.active {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3);
        }

        .nav-button:not(.active) {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
        }

        .nav-button:not(.active):hover {
            background: rgba(255, 255, 255, 0.2);
            color: var(--text-primary);
        }

        /* Main Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 2rem;
        }

        /* Sidebar */
        .settings-sidebar {
            background: var(--card-bg);
            border-radius: 1rem;
            border: 1px solid var(--border-color);
            padding: 1.5rem;
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .sidebar-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .sidebar-nav-item {
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            text-decoration: none;
            color: var(--text-secondary);
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-nav-item:hover {
            background: rgba(139, 92, 246, 0.1);
            color: var(--primary-purple);
        }

        .sidebar-nav-item.active {
            background: var(--gradient-primary);
            color: white;
        }

        /* Main Content */
        .settings-content {
            background: var(--card-bg);
            border-radius: 1rem;
            border: 1px solid var(--border-color);
            padding: 2rem;
        }

        .settings-section {
            display: none;
        }

        .settings-section.active {
            display: block;
        }

        .section-header {
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-description {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            background: var(--dark-bg);
            color: var(--text-primary);
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }

        .form-textarea {
            min-height: 100px;
            resize: vertical;
        }

        .form-select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            background: var(--dark-bg);
            color: var(--text-primary);
            font-size: 0.9rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-checkbox {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .form-checkbox input[type="checkbox"] {
            width: 1.25rem;
            height: 1.25rem;
            accent-color: var(--primary-purple);
        }

        .form-checkbox label {
            color: var(--text-primary);
            font-weight: 500;
            cursor: pointer;
        }

        /* Buttons */
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(139, 92, 246, 0.4);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--primary-red), #dc2626);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--primary-green), #059669);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        }

        /* Profile Section */
        .profile-header {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
            padding: 2rem;
            background: rgba(139, 92, 246, 0.05);
            border-radius: 1rem;
            border: 1px solid var(--border-color);
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: 700;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-upload {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 2.5rem;
            height: 2.5rem;
            background: var(--primary-purple);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .avatar-upload:hover {
            background: var(--primary-orange);
            transform: scale(1.1);
        }

        .profile-info h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .profile-info p {
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
        }

        .profile-role {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: var(--gradient-primary);
            color: white;
            border-radius: 1rem;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        /* Security Section */
        .security-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            background: var(--dark-bg);
            border-radius: 0.75rem;
            border: 1px solid var(--border-color);
            margin-bottom: 1rem;
        }

        .security-info h3 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .security-info p {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .security-status {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-indicator {
            width: 0.75rem;
            height: 0.75rem;
            border-radius: 50%;
        }

        .status-active {
            background: var(--primary-green);
        }

        .status-inactive {
            background: var(--primary-red);
        }

        .status-pending {
            background: var(--primary-yellow);
        }

        /* Notifications Section */
        .notification-group {
            margin-bottom: 2rem;
        }

        .notification-group-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Theme Section */
        .theme-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .theme-option {
            padding: 1.5rem;
            border: 2px solid var(--border-color);
            border-radius: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }

        .theme-option:hover {
            border-color: var(--primary-purple);
            transform: translateY(-2px);
        }

        .theme-option.active {
            border-color: var(--primary-purple);
            background: rgba(139, 92, 246, 0.1);
        }

        .theme-preview {
            width: 100%;
            height: 60px;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }

        .theme-dark {
            background: linear-gradient(135deg, #0f172a, #1e293b);
        }

        .theme-light {
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        }

        .theme-auto {
            background: linear-gradient(135deg, #0f172a, #f8fafc);
        }

        .theme-name {
            font-weight: 600;
            color: var(--text-primary);
        }

        /* API Keys Section */
        .api-key-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            background: var(--dark-bg);
            border-radius: 0.75rem;
            border: 1px solid var(--border-color);
            margin-bottom: 1rem;
        }

        .api-key-info h3 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .api-key-info p {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .api-key-value {
            font-family: 'Courier New', monospace;
            background: rgba(139, 92, 246, 0.1);
            padding: 0.5rem;
            border-radius: 0.25rem;
            color: var(--primary-purple);
            font-size: 0.8rem;
        }

        /* Danger Zone */
        .danger-zone {
            background: rgba(239, 68, 68, 0.05);
            border: 1px solid rgba(239, 68, 68, 0.2);
            border-radius: 1rem;
            padding: 2rem;
            margin-top: 2rem;
        }

        .danger-zone h3 {
            color: var(--primary-red);
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .danger-zone p {
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .settings-sidebar {
                position: static;
                order: 2;
            }
            
            .settings-content {
                order: 1;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
            
            .theme-options {
                grid-template-columns: 1fr;
            }
        }

        /* Loading Animation */
        .loading {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 200px;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid var(--border-color);
            border-top: 4px solid var(--primary-purple);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-cog"></i>
                Настройки
            </div>
            <div class="nav-buttons">
                <a href="{{ route('user.dashboard') }}" class="nav-button">
                    <i class="fas fa-tachometer-alt"></i>
                    Дашборд
                </a>
                <a href="{{ route('projects') }}" class="nav-button">
                    <i class="fas fa-project-diagram"></i>
                    Проекты
                </a>
                <a href="{{ route('reports') }}" class="nav-button">
                    <i class="fas fa-chart-bar"></i>
                    Отчеты
                </a>
                <a href="{{ route('kanban') }}" class="nav-button">
                    <i class="fas fa-columns"></i>
                    Канбан
                </a>
                <a href="{{ route('calendar') }}" class="nav-button">
                    <i class="fas fa-calendar-alt"></i>
                    Календарь
                </a>
                <a href="{{ route('settings') }}" class="nav-button active">
                    <i class="fas fa-cog"></i>
                    Настройки
                </a>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="container">
        <!-- Sidebar -->
        <div class="settings-sidebar">
            <h2 class="sidebar-title">
                <i class="fas fa-cog"></i>
                Настройки
            </h2>
            <nav class="sidebar-nav">
                <a href="#profile" class="sidebar-nav-item active" onclick="showSection('profile')">
                    <i class="fas fa-user"></i>
                    Профиль
                </a>
                <a href="#security" class="sidebar-nav-item" onclick="showSection('security')">
                    <i class="fas fa-shield-alt"></i>
                    Безопасность
                </a>
                <a href="#notifications" class="sidebar-nav-item" onclick="showSection('notifications')">
                    <i class="fas fa-bell"></i>
                    Уведомления
                </a>
                <a href="#appearance" class="sidebar-nav-item" onclick="showSection('appearance')">
                    <i class="fas fa-palette"></i>
                    Внешний вид
                </a>
                <a href="#api" class="sidebar-nav-item" onclick="showSection('api')">
                    <i class="fas fa-key"></i>
                    API ключи
                </a>
                <a href="#integrations" class="sidebar-nav-item" onclick="showSection('integrations')">
                    <i class="fas fa-plug"></i>
                    Интеграции
                </a>
                <a href="#billing" class="sidebar-nav-item" onclick="showSection('billing')">
                    <i class="fas fa-credit-card"></i>
                    Биллинг
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="settings-content">
            <!-- Profile Section -->
            <div class="settings-section active" id="profile-section">
                <div class="section-header">
                    <h1 class="section-title">
                        <i class="fas fa-user"></i>
                        Профиль пользователя
                    </h1>
                    <p class="section-description">
                        Управляйте информацией о вашем профиле и настройками аккаунта
                    </p>
                </div>

                <div class="profile-header">
                    <div class="profile-avatar">
                        <span>{{ substr(auth()->user()->fio ?? 'П', 0, 1) }}</span>
                        <div class="avatar-upload" onclick="uploadAvatar()">
                            <i class="fas fa-camera"></i>
                        </div>
                    </div>
                    <div class="profile-info">
                        <h2>{{ auth()->user()->fio ?? 'Пользователь' }}</h2>
                        <p>{{ auth()->user()->email ?? 'user@example.com' }}</p>
                        <p>Последний вход: {{ now()->format('d.m.Y H:i') }}</p>
                        <span class="profile-role">{{ auth()->user()->role ?? 'Пользователь' }}</span>
                    </div>
                </div>

                <form id="profile-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Имя</label>
                            <input type="text" class="form-input" value="{{ auth()->user()->fio ?? '' }}" id="user-name">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-input" value="{{ auth()->user()->email ?? '' }}" id="user-email">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Телефон</label>
                            <input type="tel" class="form-input" placeholder="+7 (999) 123-45-67" id="user-phone">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Должность</label>
                            <input type="text" class="form-input" placeholder="Менеджер проектов" id="user-position">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">О себе</label>
                        <textarea class="form-input form-textarea" placeholder="Расскажите о себе..." id="user-bio"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Часовой пояс</label>
                        <select class="form-select" id="user-timezone">
                            <option value="Europe/Moscow" selected>Москва (UTC+3)</option>
                            <option value="Europe/Kiev">Киев (UTC+2)</option>
                            <option value="Asia/Almaty">Алматы (UTC+6)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Сохранить изменения
                    </button>
                </form>
            </div>

            <!-- Security Section -->
            <div class="settings-section" id="security-section">
                <div class="section-header">
                    <h1 class="section-title">
                        <i class="fas fa-shield-alt"></i>
                        Безопасность
                    </h1>
                    <p class="section-description">
                        Управляйте безопасностью вашего аккаунта и настройками входа
                    </p>
                </div>

                <div class="security-item">
                    <div class="security-info">
                        <h3>Пароль</h3>
                        <p>Последнее изменение: 15.10.2024</p>
                    </div>
                    <div class="security-status">
                        <div class="status-indicator status-active"></div>
                        <button class="btn btn-secondary" onclick="changePassword()">
                            <i class="fas fa-key"></i>
                            Изменить
                        </button>
                    </div>
                </div>

                <div class="security-item">
                    <div class="security-info">
                        <h3>Двухфакторная аутентификация</h3>
                        <p>Дополнительная защита вашего аккаунта</p>
                    </div>
                    <div class="security-status">
                        <div class="status-indicator status-inactive"></div>
                        <button class="btn btn-primary" onclick="enable2FA()">
                            <i class="fas fa-mobile-alt"></i>
                            Включить
                        </button>
                    </div>
                </div>

                <div class="security-item">
                    <div class="security-info">
                        <h3>Активные сессии</h3>
                        <p>Управление устройствами с доступом к аккаунту</p>
                    </div>
                    <div class="security-status">
                        <div class="status-indicator status-active"></div>
                        <button class="btn btn-secondary" onclick="manageSessions()">
                            <i class="fas fa-desktop"></i>
                            Управлять
                        </button>
                    </div>
                </div>

                <div class="security-item">
                    <div class="security-info">
                        <h3>API доступ</h3>
                        <p>Настройки доступа к API</p>
                    </div>
                    <div class="security-status">
                        <div class="status-indicator status-pending"></div>
                        <button class="btn btn-secondary" onclick="manageAPI()">
                            <i class="fas fa-code"></i>
                            Настроить
                        </button>
                    </div>
                </div>
            </div>

            <!-- Notifications Section -->
            <div class="settings-section" id="notifications-section">
                <div class="section-header">
                    <h1 class="section-title">
                        <i class="fas fa-bell"></i>
                        Уведомления
                    </h1>
                    <p class="section-description">
                        Настройте, какие уведомления вы хотите получать
                    </p>
                </div>

                <div class="notification-group">
                    <h3 class="notification-group-title">
                        <i class="fas fa-envelope"></i>
                        Email уведомления
                    </h3>
                    <div class="form-checkbox">
                        <input type="checkbox" id="email-projects" checked>
                        <label for="email-projects">Обновления проектов</label>
                    </div>
                    <div class="form-checkbox">
                        <input type="checkbox" id="email-deadlines" checked>
                        <label for="email-deadlines">Напоминания о дедлайнах</label>
                    </div>
                    <div class="form-checkbox">
                        <input type="checkbox" id="email-meetings">
                        <label for="email-meetings">Уведомления о встречах</label>
                    </div>
                    <div class="form-checkbox">
                        <input type="checkbox" id="email-system" checked>
                        <label for="email-system">Системные уведомления</label>
                    </div>
                </div>

                <div class="notification-group">
                    <h3 class="notification-group-title">
                        <i class="fas fa-mobile-alt"></i>
                        Push уведомления
                    </h3>
                    <div class="form-checkbox">
                        <input type="checkbox" id="push-projects" checked>
                        <label for="push-projects">Обновления проектов</label>
                    </div>
                    <div class="form-checkbox">
                        <input type="checkbox" id="push-deadlines" checked>
                        <label for="push-deadlines">Напоминания о дедлайнах</label>
                    </div>
                    <div class="form-checkbox">
                        <input type="checkbox" id="push-messages">
                        <label for="push-messages">Новые сообщения</label>
                    </div>
                </div>

                <div class="notification-group">
                    <h3 class="notification-group-title">
                        <i class="fas fa-desktop"></i>
                        Внутренние уведомления
                    </h3>
                    <div class="form-checkbox">
                        <input type="checkbox" id="internal-all" checked>
                        <label for="internal-all">Все уведомления</label>
                    </div>
                    <div class="form-checkbox">
                        <input type="checkbox" id="internal-sound" checked>
                        <label for="internal-sound">Звуковые уведомления</label>
                    </div>
                </div>

                <button class="btn btn-primary" onclick="saveNotifications()">
                    <i class="fas fa-save"></i>
                    Сохранить настройки
                </button>
            </div>

            <!-- Appearance Section -->
            <div class="settings-section" id="appearance-section">
                <div class="section-header">
                    <h1 class="section-title">
                        <i class="fas fa-palette"></i>
                        Внешний вид
                    </h1>
                    <p class="section-description">
                        Настройте внешний вид интерфейса под ваши предпочтения
                    </p>
                </div>

                <div class="form-group">
                    <label class="form-label">Тема оформления</label>
                    <div class="theme-options">
                        <div class="theme-option active" onclick="selectTheme('dark')">
                            <div class="theme-preview theme-dark"></div>
                            <div class="theme-name">Темная</div>
                        </div>
                        <div class="theme-option" onclick="selectTheme('light')">
                            <div class="theme-preview theme-light"></div>
                            <div class="theme-name">Светлая</div>
                        </div>
                        <div class="theme-option" onclick="selectTheme('auto')">
                            <div class="theme-preview theme-auto"></div>
                            <div class="theme-name">Автоматическая</div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Язык интерфейса</label>
                    <select class="form-select" id="interface-language">
                        <option value="ru" selected>Русский</option>
                        <option value="en">English</option>
                        <option value="de">Deutsch</option>
                        <option value="fr">Français</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Плотность интерфейса</label>
                    <select class="form-select" id="interface-density">
                        <option value="compact">Компактная</option>
                        <option value="normal" selected>Обычная</option>
                        <option value="comfortable">Комфортная</option>
                    </select>
                </div>

                <div class="form-checkbox">
                    <input type="checkbox" id="animations" checked>
                    <label for="animations">Включить анимации</label>
                </div>

                <div class="form-checkbox">
                    <input type="checkbox" id="sidebar-collapsed">
                    <label for="sidebar-collapsed">Свернутая боковая панель</label>
                </div>

                <button class="btn btn-primary" onclick="saveAppearance()">
                    <i class="fas fa-save"></i>
                    Применить настройки
                </button>
            </div>

            <!-- API Section -->
            <div class="settings-section" id="api-section">
                <div class="section-header">
                    <h1 class="section-title">
                        <i class="fas fa-key"></i>
                        API ключи
                    </h1>
                    <p class="section-description">
                        Управляйте API ключами для интеграции с внешними сервисами
                    </p>
                </div>

                <div class="api-key-item">
                    <div class="api-key-info">
                        <h3>Основной API ключ</h3>
                        <p>Используется для основных операций</p>
                    </div>
                    <div class="api-key-value">rtk_****_****_****_****_****_****</div>
                </div>

                <div class="api-key-item">
                    <div class="api-key-info">
                        <h3>Ключ для интеграций</h3>
                        <p>Специальный ключ для внешних интеграций</p>
                    </div>
                    <div class="api-key-value">rtk_int_****_****_****_****</div>
                </div>

                <button class="btn btn-primary" onclick="generateNewKey()">
                    <i class="fas fa-plus"></i>
                    Создать новый ключ
                </button>
            </div>

            <!-- Integrations Section -->
            <div class="settings-section" id="integrations-section">
                <div class="section-header">
                    <h1 class="section-title">
                        <i class="fas fa-plug"></i>
                        Интеграции
                    </h1>
                    <p class="section-description">
                        Подключите внешние сервисы для расширения функциональности
                    </p>
                </div>

                <div class="security-item">
                    <div class="security-info">
                        <h3>Slack</h3>
                        <p>Интеграция с Slack для уведомлений</p>
                    </div>
                    <div class="security-status">
                        <div class="status-indicator status-inactive"></div>
                        <button class="btn btn-primary" onclick="connectSlack()">
                            <i class="fab fa-slack"></i>
                            Подключить
                        </button>
                    </div>
                </div>

                <div class="security-item">
                    <div class="security-info">
                        <h3>Google Calendar</h3>
                        <p>Синхронизация с Google Calendar</p>
                    </div>
                    <div class="security-status">
                        <div class="status-indicator status-active"></div>
                        <button class="btn btn-secondary" onclick="manageGoogleCalendar()">
                            <i class="fab fa-google"></i>
                            Управлять
                        </button>
                    </div>
                </div>

                <div class="security-item">
                    <div class="security-info">
                        <h3>Microsoft Teams</h3>
                        <p>Интеграция с Microsoft Teams</p>
                    </div>
                    <div class="security-status">
                        <div class="status-indicator status-inactive"></div>
                        <button class="btn btn-primary" onclick="connectTeams()">
                            <i class="fab fa-microsoft"></i>
                            Подключить
                        </button>
                    </div>
                </div>
            </div>

            <!-- Billing Section -->
            <div class="settings-section" id="billing-section">
                <div class="section-header">
                    <h1 class="section-title">
                        <i class="fas fa-credit-card"></i>
                        Биллинг
                    </h1>
                    <p class="section-description">
                        Управляйте подпиской и платежными методами
                    </p>
                </div>

                <div class="security-item">
                    <div class="security-info">
                        <h3>Текущий план</h3>
                        <p>Бизнес план - ₽2,990/месяц</p>
                    </div>
                    <div class="security-status">
                        <button class="btn btn-primary" onclick="changePlan()">
                            <i class="fas fa-arrow-up"></i>
                            Изменить план
                        </button>
                    </div>
                </div>

                <div class="security-item">
                    <div class="security-info">
                        <h3>Следующий платеж</h3>
                        <p>15 ноября 2024 - ₽2,990</p>
                    </div>
                    <div class="security-status">
                        <button class="btn btn-secondary" onclick="viewInvoices()">
                            <i class="fas fa-file-invoice"></i>
                            Счета
                        </button>
                    </div>
                </div>

                <div class="security-item">
                    <div class="security-info">
                        <h3>Способ оплаты</h3>
                        <p>**** **** **** 1234</p>
                    </div>
                    <div class="security-status">
                        <button class="btn btn-secondary" onclick="updatePayment()">
                            <i class="fas fa-credit-card"></i>
                            Обновить
                        </button>
                    </div>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="danger-zone">
                <h3>
                    <i class="fas fa-exclamation-triangle"></i>
                    Опасная зона
                </h3>
                <p>
                    Эти действия необратимы. Пожалуйста, будьте осторожны.
                </p>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <button class="btn btn-danger" onclick="exportData()">
                        <i class="fas fa-download"></i>
                        Экспорт данных
                    </button>
                    <button class="btn btn-danger" onclick="deleteAccount()">
                        <i class="fas fa-trash"></i>
                        Удалить аккаунт
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Section navigation
        function showSection(sectionId) {
            // Hide all sections
            document.querySelectorAll('.settings-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Remove active class from all nav items
            document.querySelectorAll('.sidebar-nav-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Show selected section
            document.getElementById(sectionId + '-section').classList.add('active');
            
            // Add active class to clicked nav item
            event.target.classList.add('active');
        }

        // Profile form handling
        document.getElementById('profile-form').addEventListener('submit', function(e) {
            e.preventDefault();
            showNotification('Профиль обновлен успешно!', 'success');
        });

        // Security functions
        function changePassword() {
            showNotification('Функция изменения пароля в разработке', 'info');
        }

        function enable2FA() {
            showNotification('Настройка 2FA в разработке', 'info');
        }

        function manageSessions() {
            showNotification('Управление сессиями в разработке', 'info');
        }

        function manageAPI() {
            showNotification('Настройка API в разработке', 'info');
        }

        // Notification functions
        function saveNotifications() {
            showNotification('Настройки уведомлений сохранены!', 'success');
        }

        // Appearance functions
        function selectTheme(theme) {
            document.querySelectorAll('.theme-option').forEach(option => {
                option.classList.remove('active');
            });
            event.target.closest('.theme-option').classList.add('active');
            
            // Apply theme (this would typically save to localStorage or send to server)
            document.body.setAttribute('data-theme', theme);
            showNotification(`Тема "${theme}" применена!`, 'success');
        }

        function saveAppearance() {
            showNotification('Настройки внешнего вида сохранены!', 'success');
        }

        // API functions
        function generateNewKey() {
            if (confirm('Создать новый API ключ? Старый ключ будет деактивирован.')) {
                showNotification('Новый API ключ создан!', 'success');
            }
        }

        // Integration functions
        function connectSlack() {
            showNotification('Подключение к Slack в разработке', 'info');
        }

        function manageGoogleCalendar() {
            showNotification('Управление Google Calendar в разработке', 'info');
        }

        function connectTeams() {
            showNotification('Подключение к Teams в разработке', 'info');
        }

        // Billing functions
        function changePlan() {
            showNotification('Изменение плана в разработке', 'info');
        }

        function viewInvoices() {
            showNotification('Просмотр счетов в разработке', 'info');
        }

        function updatePayment() {
            showNotification('Обновление способа оплаты в разработке', 'info');
        }

        // Avatar upload
        function uploadAvatar() {
            showNotification('Загрузка аватара в разработке', 'info');
        }

        // Danger zone functions
        function exportData() {
            if (confirm('Экспортировать все данные аккаунта? Это может занять некоторое время.')) {
                showNotification('Экспорт данных начат. Вы получите уведомление по email.', 'success');
            }
        }

        function deleteAccount() {
            if (confirm('Вы уверены, что хотите удалить аккаунт? Это действие необратимо!')) {
                if (confirm('Введите "УДАЛИТЬ" для подтверждения:')) {
                    showNotification('Удаление аккаунта в разработке', 'info');
                }
            }
        }

        // Utility functions
        function showNotification(message, type) {
            const notification = document.createElement('div');
            const colors = {
                success: 'linear-gradient(135deg, #10b981, #059669)',
                error: 'linear-gradient(135deg, #ef4444, #dc2626)',
                info: 'linear-gradient(135deg, #3b82f6, #1d4ed8)'
            };
            
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${colors[type] || colors.info};
                color: white;
                padding: 15px 20px;
                border-radius: 12px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                z-index: 10000;
                font-weight: 600;
                transform: translateX(100%);
                transition: transform 0.3s ease;
            `;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 100);
            
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            // Set current theme
            document.body.setAttribute('data-theme', 'dark');
        });
    </script>
</body>
</html>
