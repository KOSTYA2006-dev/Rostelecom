<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ростелеком Бизнес - Админ панель</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        /* Animated Background */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(45deg, #0f172a, #1e293b, #334155);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Floating Particles */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            background: rgba(139, 92, 246, 0.1);
            border-radius: 50%;
            animation: float 20s infinite linear;
        }

        @keyframes float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) rotate(360deg);
                opacity: 0;
            }
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 0;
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
            font-size: 1.8rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo i {
            font-size: 2rem;
            color: var(--primary-purple);
        }

        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.5rem 1rem;
            background: rgba(139, 92, 246, 0.1);
            border-radius: 0.75rem;
            border: 1px solid var(--border-color);
        }

        .user-avatar {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
        }

        .user-details h3 {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .user-details p {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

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

        /* Main Container */
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 6rem 2rem 2rem;
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 2rem;
        }

        /* Sidebar */
        .admin-sidebar {
            background: var(--card-bg);
            border-radius: 1.5rem;
            border: 1px solid var(--border-color);
            padding: 1.5rem;
            height: fit-content;
            position: sticky;
            top: 100px;
            box-shadow: var(--shadow-lg);
        }

        .sidebar-header {
            margin-bottom: 2rem;
            text-align: center;
        }

        .sidebar-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .sidebar-subtitle {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .sidebar-nav-item {
            padding: 1rem;
            border-radius: 0.75rem;
            text-decoration: none;
            color: var(--text-secondary);
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            position: relative;
            overflow: hidden;
        }

        .sidebar-nav-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--gradient-primary);
            opacity: 0.1;
            transition: left 0.3s ease;
        }

        .sidebar-nav-item:hover::before {
            left: 0;
        }

        .sidebar-nav-item:hover {
            background: rgba(139, 92, 246, 0.1);
            color: var(--primary-purple);
            transform: translateX(5px);
        }

        .sidebar-nav-item.active {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3);
        }

        .sidebar-nav-item.active::before {
            display: none;
        }

        .nav-icon {
            width: 1.5rem;
            height: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-badge {
            background: var(--primary-red);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 1rem;
            font-size: 0.7rem;
            font-weight: 600;
            margin-left: auto;
        }

        /* Main Content */
        .admin-content {
            background: var(--card-bg);
            border-radius: 1.5rem;
            border: 1px solid var(--border-color);
            padding: 2rem;
            box-shadow: var(--shadow-lg);
        }

        .content-header {
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .content-title {
            font-size: 2.5rem;
            font-weight: 900;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .content-subtitle {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--dark-bg);
            border-radius: 1rem;
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .stat-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .stat-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: white;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .stat-change {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .stat-change.positive {
            color: var(--primary-green);
        }

        .stat-change.negative {
            color: var(--primary-red);
        }

        .stat-change.neutral {
            color: var(--text-muted);
        }

        /* Users Table */
        .users-table-container {
            overflow-x: auto;
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
        }

        .users-table thead {
            background: var(--dark-bg);
        }

        .users-table th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--text-primary);
            border-bottom: 2px solid var(--border-color);
        }

        .users-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-secondary);
        }

        .users-table tbody tr {
            transition: all 0.3s ease;
        }

        .users-table tbody tr:hover {
            background: rgba(139, 92, 246, 0.05);
        }

        .user-avatar-small {
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.8rem;
        }

        .user-status {
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .user-status.pending {
            background: rgba(245, 158, 11, 0.2);
            color: var(--primary-yellow);
        }

        .user-status.active {
            background: rgba(16, 185, 129, 0.2);
            color: var(--primary-green);
        }

        .user-status.blocked {
            background: rgba(239, 68, 68, 0.2);
            color: var(--primary-red);
        }

        .user-role {
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .user-role.admin {
            background: rgba(139, 92, 246, 0.2);
            color: var(--primary-purple);
        }

        .user-role.analyst {
            background: rgba(59, 130, 246, 0.2);
            color: var(--primary-blue);
        }

        .user-role.user {
            background: rgba(16, 185, 129, 0.2);
            color: var(--primary-green);
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-action {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.8rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-action.edit {
            background: rgba(59, 130, 246, 0.2);
            color: var(--primary-blue);
        }

        .btn-action.edit:hover {
            background: rgba(59, 130, 246, 0.3);
        }

        .btn-action.activate {
            background: rgba(16, 185, 129, 0.2);
            color: var(--primary-green);
        }

        .btn-action.activate:hover {
            background: rgba(16, 185, 129, 0.3);
        }

        .btn-action.block {
            background: rgba(239, 68, 68, 0.2);
            color: var(--primary-red);
        }

        .btn-action.block:hover {
            background: rgba(239, 68, 68, 0.3);
        }

        .btn-action.unblock {
            background: rgba(16, 185, 129, 0.2);
            color: var(--primary-green);
        }

        .btn-action.unblock:hover {
            background: rgba(16, 185, 129, 0.3);
        }

        /* Modal */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .modal.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: var(--card-bg);
            border-radius: 1.5rem;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            border: 1px solid var(--border-color);
            transform: scale(0.9);
            transition: transform 0.3s ease;
            box-shadow: var(--shadow-xl);
        }

        .modal.active .modal-content {
            transform: scale(1);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .modal-close {
            width: 2rem;
            height: 2rem;
            border-radius: 0.5rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: var(--primary-red);
            color: white;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .form-input,
        .form-select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            background: var(--dark-bg);
            color: var(--text-primary);
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .form-input:focus,
        .form-select:focus {
            outline: none;
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }

        .modal-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
        }

        /* Notification */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            z-index: 10000;
            font-weight: 600;
            transform: translateX(100%);
            transition: transform 0.3s ease;
            color: white;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.success {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .notification.error {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .notification.info {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .admin-container {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .admin-sidebar {
                position: static;
                order: 2;
            }
            
            .admin-content {
                order: 1;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
        }

        /* Loading */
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
    <!-- Animated Background -->
    <div class="bg-animation"></div>
    <div class="particles" id="particles"></div>

    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-crown"></i>
                Админ панель
            </div>
            <div class="header-actions">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ substr(auth()->user()->fio ?? 'А', 0, 1) }}
                    </div>
                    <div class="user-details">
                        <h3>{{ auth()->user()->fio ?? 'Администратор' }}</h3>
                        <p>Системный администратор</p>
                    </div>
                </div>
                <a href="{{ route('main') }}" class="btn btn-secondary">
                    <i class="fas fa-home"></i>
                    На главную
                </a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-sign-out-alt"></i>
                        Выйти
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="admin-sidebar">
            <div class="sidebar-header">
                <h2 class="sidebar-title">
                    <i class="fas fa-tachometer-alt"></i>
                    Панель управления
                </h2>
                <p class="sidebar-subtitle">Система администрирования</p>
            </div>
            <nav class="sidebar-nav">
                <a href="#" class="sidebar-nav-item active" onclick="showSection('dashboard')">
                    <div class="nav-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <span>Дашборд</span>
                </a>
                <a href="#" class="sidebar-nav-item" onclick="showSection('users')">
                    <div class="nav-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <span>Пользователи</span>
                    <div class="nav-badge" id="pending-count">0</div>
                </a>
                <a href="#" class="sidebar-nav-item" onclick="showSection('settings')">
                    <div class="nav-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <span>Настройки</span>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="admin-content">
            <!-- Dashboard Section -->
            <div class="content-section active" id="dashboard-section">
                <div class="content-header">
                    <h1 class="content-title">
                        <i class="fas fa-chart-line"></i>
                        Дашборд администратора
                    </h1>
                    <p class="content-subtitle">Обзор системы и ключевые метрики</p>
                </div>

                <!-- Stats Grid -->
                <div class="stats-grid" id="dashboard-stats">
                    <!-- Stats will be loaded via AJAX -->
                    <div class="loading">
                        <div class="spinner"></div>
                    </div>
                </div>
            </div>

            <!-- Users Section -->
            <div class="content-section" id="users-section" style="display: none;">
                <div class="content-header">
                    <h1 class="content-title">
                        <i class="fas fa-users"></i>
                        Управление пользователями
                    </h1>
                    <p class="content-subtitle">Активация, блокировка и назначение ролей</p>
                </div>

                <div class="users-table-container">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>Пользователь</th>
                                <th>Email</th>
                                <th>Роль</th>
                                <th>Статус</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody id="users-table-body">
                            <!-- Users will be loaded via AJAX -->
                            <tr>
                                <td colspan="5" class="loading">
                                    <div class="spinner"></div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Settings Section -->
            <div class="content-section" id="settings-section" style="display: none;">
                <div class="content-header">
                    <h1 class="content-title">
                        <i class="fas fa-cog"></i>
                        Настройки системы
                    </h1>
                    <p class="content-subtitle">Конфигурация системы</p>
                </div>
                
                <div class="content">
                    <p>Настройки системы будут доступны в следующей версии.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Activate User Modal -->
    <div class="modal" id="activate-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Активация пользователя</h3>
                <button class="modal-close" onclick="closeModal('activate-modal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="activate-form" onsubmit="return activateUser(event)">
                <div class="form-group">
                    <label class="form-label">Роль</label>
                    <select class="form-select" name="role" required>
                        <option value="">Выберите роль</option>
                        <option value="user">Пользователь</option>
                        <option value="analyst">Аналитик</option>
                        <option value="admin">Администратор</option>
                    </select>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('activate-modal')">Отмена</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i>
                        Активировать
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentUserId = null;
        let users = [];

        // Create floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 30;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                
                const size = Math.random() * 4 + 2;
                particle.style.width = size + 'px';
                particle.style.height = size + 'px';
                particle.style.left = Math.random() * 100 + '%';
                
                const duration = Math.random() * 10 + 15;
                particle.style.animationDuration = duration + 's';
                particle.style.animationDelay = Math.random() * 20 + 's';
                
                particlesContainer.appendChild(particle);
            }
        }

        // Section navigation
        function showSection(sectionId) {
            // Hide all sections
            document.querySelectorAll('.content-section').forEach(section => {
                section.style.display = 'none';
            });
            
            // Remove active class from all nav items
            document.querySelectorAll('.sidebar-nav-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Show selected section
            document.getElementById(sectionId + '-section').style.display = 'block';
            
            // Add active class to clicked nav item
            event.target.closest('.sidebar-nav-item').classList.add('active');

            // Load section data
            if (sectionId === 'dashboard') {
                loadDashboard();
            } else if (sectionId === 'users') {
                loadUsers();
            }
        }

        // Load Dashboard
        function loadDashboard() {
            fetch('/admin/api/stats', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                renderDashboardStats(data);
                updatePendingCount(data.pending_users || 0);
            })
            .catch(error => {
                console.error('Error loading dashboard:', error);
                showNotification('Ошибка загрузки дашборда', 'error');
            });
        }

        function renderDashboardStats(data) {
            const statsContainer = document.getElementById('dashboard-stats');
            const stats = [
                { title: 'Всего пользователей', value: data.total_users || 0, change: '+12%', icon: 'users', color: 'var(--gradient-primary)' },
                { title: 'Активных пользователей', value: data.active_users || 0, change: '+8%', icon: 'user-check', color: 'var(--gradient-secondary)' },
                { title: 'Ожидают активации', value: data.pending_users || 0, change: '', icon: 'clock', color: 'linear-gradient(135deg, #f59e0b, #d97706)' },
                { title: 'Заблокированных', value: data.blocked_users || 0, change: '-2%', icon: 'ban', color: 'linear-gradient(135deg, #ef4444, #dc2626)' },
            ];

            statsContainer.innerHTML = stats.map(stat => `
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-title">${stat.title}</div>
                        <div class="stat-icon" style="background: ${stat.color};">
                            <i class="fas fa-${stat.icon}"></i>
                        </div>
                    </div>
                    <div class="stat-value">${stat.value}</div>
                    ${stat.change ? `<div class="stat-change ${stat.change.includes('+') ? 'positive' : 'negative'}">
                        <i class="fas fa-arrow-${stat.change.includes('+') ? 'up' : 'down'}"></i>
                        ${stat.change}
                    </div>` : ''}
                </div>
            `).join('');
        }

        function updatePendingCount(count) {
            const pendingBadge = document.getElementById('pending-count');
            if (pendingBadge) {
                pendingBadge.textContent = count;
            }
        }

        // Load Users
        function loadUsers() {
            fetch('{{ route("admin.users.index") }}', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                users = data.users;
                renderUsersTable(users);
            })
            .catch(error => {
                console.error('Error loading users:', error);
                showNotification('Ошибка загрузки пользователей', 'error');
            });
        }

        function renderUsersTable(usersList) {
            const tbody = document.getElementById('users-table-body');
            
            if (!usersList || usersList.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: var(--text-secondary);">Нет пользователей</td></tr>';
                return;
            }

            tbody.innerHTML = usersList.map(user => {
                const status = getUserStatus(user);
                const role = getUserRole(user);
                
                return `
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <div class="user-avatar-small">${user.fio ? user.fio.charAt(0).toUpperCase() : 'U'}</div>
                                <span>${user.fio || 'Без имени'}</span>
                            </div>
                        </td>
                        <td>${user.email || '-'}</td>
                        <td><span class="user-role ${user.role || 'pending'}">${role}</span></td>
                        <td><span class="user-status ${status.class}">${status.text}</span></td>
                        <td>
                            <div class="action-buttons">
                                ${!user.role ? `
                                    <button class="btn-action activate" onclick="openActivateModal(${user.id})">
                                        <i class="fas fa-check"></i>
                                        Активировать
                                    </button>
                                ` : ''}
                                ${user.is_blocked ? `
                                    <button class="btn-action unblock" onclick="unblockUser(${user.id})">
                                        <i class="fas fa-unlock"></i>
                                        Разблокировать
                                    </button>
                                ` : user.role ? `
                                    <button class="btn-action block" onclick="blockUser(${user.id})">
                                        <i class="fas fa-ban"></i>
                                        Заблокировать
                                    </button>
                                ` : ''}
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function getUserStatus(user) {
            if (user.is_blocked) {
                return { class: 'blocked', text: 'Заблокирован' };
            }
            if (!user.role) {
                return { class: 'pending', text: 'Ожидает активации' };
            }
            return { class: 'active', text: 'Активен' };
        }

        function getUserRole(user) {
            switch (user.role) {
                case 'admin': return 'Администратор';
                case 'analyst': return 'Аналитик';
                case 'user': return 'Пользователь';
                default: return 'Не назначена';
            }
        }

        // User Actions
        function openActivateModal(userId) {
            currentUserId = userId;
            document.getElementById('activate-modal').classList.add('active');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
            currentUserId = null;
        }

        function activateUser(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);
            const role = formData.get('role');

            if (!role) {
                showNotification('Выберите роль', 'error');
                return false;
            }

            fetch(`/admin/users/${currentUserId}/activate`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ role: role })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal('activate-modal');
                    showNotification(data.message || 'Пользователь успешно активирован', 'success');
                    loadUsers();
                    loadDashboard();
                } else {
                    showNotification(data.message || 'Ошибка при активации', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Ошибка при активации пользователя', 'error');
            });

            return false;
        }

        function blockUser(userId) {
            if (!confirm('Вы уверены, что хотите заблокировать этого пользователя?')) {
                return;
            }

            fetch(`/admin/users/${userId}/block`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message || 'Пользователь заблокирован', 'success');
                    loadUsers();
                    loadDashboard();
                } else {
                    showNotification(data.message || 'Ошибка при блокировке', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Ошибка при блокировке пользователя', 'error');
            });
        }

        function unblockUser(userId) {
            if (!confirm('Вы уверены, что хотите разблокировать этого пользователя?')) {
                return;
            }

            fetch(`/admin/users/${userId}/unblock`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message || 'Пользователь разблокирован', 'success');
                    loadUsers();
                    loadDashboard();
                } else {
                    showNotification(data.message || 'Ошибка при разблокировке', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Ошибка при разблокировке пользователя', 'error');
            });
        }

        // Notification system
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.add('show');
            }, 100);
            
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => {
                    if (notification.parentNode) {
                        document.body.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Close modals on outside click
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal')) {
                e.target.classList.remove('active');
            }
        });

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            createParticles();
            loadDashboard();
        });
    </script>
</body>
</html>