<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ростелеком Бизнес - Управление проектами</title>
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
            animation: gradientShift 20s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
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

        .nav {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-link {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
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

        .nav-link:hover::before {
            left: 0;
        }

        .nav-link:hover {
            color: var(--primary-purple);
            transform: translateY(-2px);
        }

        .nav-link.active {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3);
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
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 6rem 2rem 2rem;
        }

        /* Page Header */
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .page-title {
            font-size: 3rem;
            font-weight: 900;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .page-subtitle {
            font-size: 1.2rem;
            color: var(--text-secondary);
            max-width: 600px;
            margin: 0 auto;
        }

        /* Stats Overview */
        .stats-overview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--card-bg);
            border-radius: 1.5rem;
            padding: 2rem;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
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
            transform: translateY(-10px);
            box-shadow: var(--shadow-xl);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .stat-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .stat-icon {
            width: 3rem;
            height: 3rem;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .stat-value {
            font-size: 3rem;
            font-weight: 900;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .stat-change {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
        }

        .stat-change.positive {
            color: var(--primary-green);
        }

        .stat-change.negative {
            color: var(--primary-red);
        }

        /* Filters Section */
        .filters-section {
            background: var(--card-bg);
            border-radius: 1.5rem;
            padding: 2rem;
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
            box-shadow: var(--shadow-lg);
        }

        .filters-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .filters-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .filter-label {
            font-weight: 600;
            color: var(--text-primary);
        }

        .filter-select {
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 0.75rem;
            background: var(--dark-bg);
            color: var(--text-primary);
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }

        /* Projects Grid */
        .projects-section {
            background: var(--card-bg);
            border-radius: 1.5rem;
            padding: 2rem;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-lg);
        }

        .projects-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .projects-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        .project-card {
            background: var(--dark-bg);
            border-radius: 1rem;
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .project-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-primary);
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-purple);
        }

        .project-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .project-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .project-status {
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-active {
            background: rgba(16, 185, 129, 0.2);
            color: var(--primary-green);
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.2);
            color: var(--primary-yellow);
        }

        .status-completed {
            background: rgba(59, 130, 246, 0.2);
            color: var(--primary-blue);
        }

        .status-cancelled {
            background: rgba(239, 68, 68, 0.2);
            color: var(--primary-red);
        }

        .project-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .project-detail {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .project-detail-label {
            font-size: 0.8rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .project-detail-value {
            font-weight: 600;
            color: var(--text-primary);
        }

        .project-progress {
            margin-bottom: 1rem;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .progress-label {
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .progress-percentage {
            font-weight: 600;
            color: var(--text-primary);
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: var(--border-color);
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: var(--gradient-primary);
            border-radius: 4px;
            transition: width 0.3s ease;
        }

        .project-actions {
            display: flex;
            gap: 0.5rem;
        }

        .action-btn {
            flex: 1;
            padding: 0.5rem;
            border-radius: 0.5rem;
            border: 1px solid var(--border-color);
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
            font-size: 0.8rem;
        }

        .action-btn:hover {
            background: var(--primary-purple);
            color: white;
            border-color: var(--primary-purple);
        }

        /* Charts Section */
        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .chart-card {
            background: var(--card-bg);
            border-radius: 1.5rem;
            padding: 2rem;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-lg);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .chart-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .charts-section {
                grid-template-columns: 1fr;
            }
            
            .projects-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .stats-overview {
                grid-template-columns: 1fr;
            }
            
            .filters-grid {
                grid-template-columns: 1fr;
            }
            
            .page-title {
                font-size: 2rem;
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
    <!-- Animated Background -->
    <div class="bg-animation"></div>

    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-project-diagram"></i>
                Ростелеком Бизнес
            </div>
            <nav class="nav">
                <a href="{{ route('main') }}" class="nav-link">
                    <i class="fas fa-home"></i>
                    Главная
                </a>
                <a href="{{ route('project.dashboard') }}" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i>
                    Дашборд
                </a>
                <a href="{{ route('reports') }}" class="nav-link">
                    <i class="fas fa-chart-bar"></i>
                    Отчеты
                </a>
                <a href="{{ route('kanban') }}" class="nav-link">
                    <i class="fas fa-columns"></i>
                    Канбан
                </a>
                <a href="{{ route('calendar') }}" class="nav-link">
                    <i class="fas fa-calendar"></i>
                    Календарь
                </a>
                <a href="{{ route('settings') }}" class="nav-link">
                    <i class="fas fa-cog"></i>
                    Настройки
                </a>
            </nav>
            <div class="header-actions">
                @auth
                    <div class="user-info">
                        <div class="user-avatar">
                            {{ substr(auth()->user()->fio ?? 'П', 0, 1) }}
                        </div>
                        <div class="user-details">
                            <h3>{{ auth()->user()->fio ?? 'Пользователь' }}</h3>
                            <p>{{ auth()->user()->role ?? 'user' }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary">
                            <i class="fas fa-sign-out-alt"></i>
                            Выйти
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary">
                        <i class="fas fa-sign-in-alt"></i>
                        Войти
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="main-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-project-diagram"></i>
                Управление проектами
            </h1>
            <p class="page-subtitle">
                Полный контроль над всеми проектами компании. Создавайте, отслеживайте и управляйте проектами в одном месте.
            </p>
        </div>

        <!-- Stats Overview -->
        <div class="stats-overview">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-title">Всего проектов</div>
                    <div class="stat-icon" style="background: var(--gradient-primary);">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                </div>
                <div class="stat-value">127</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    +8 за месяц
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-title">Активные проекты</div>
                    <div class="stat-icon" style="background: var(--gradient-secondary);">
                        <i class="fas fa-play-circle"></i>
                    </div>
                </div>
                <div class="stat-value">89</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    +12 за неделю
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-title">Завершенные</div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, var(--primary-green), #059669);">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="stat-value">38</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    +5 за неделю
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-title">Общая стоимость</div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, var(--primary-yellow), #d97706);">
                        <i class="fas fa-ruble-sign"></i>
                    </div>
                </div>
                <div class="stat-value">₽45.2M</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    +15% за месяц
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-section">
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Динамика проектов по месяцам</h3>
                </div>
                <div class="chart-container">
                    <canvas id="projects-chart"></canvas>
                </div>
            </div>
            
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Статусы проектов</h3>
                </div>
                <div class="chart-container">
                    <canvas id="status-chart"></canvas>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="filters-section">
            <div class="filters-header">
                <h3 class="filters-title">Фильтры и поиск</h3>
                <button class="btn btn-primary" onclick="createProject()">
                    <i class="fas fa-plus"></i>
                    Создать проект
                </button>
            </div>
            <div class="filters-grid">
                <div class="filter-group">
                    <label class="filter-label">Статус</label>
                    <select class="filter-select" id="status-filter">
                        <option value="">Все статусы</option>
                        <option value="active">Активные</option>
                        <option value="pending">В ожидании</option>
                        <option value="completed">Завершенные</option>
                        <option value="cancelled">Отмененные</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Менеджер</label>
                    <select class="filter-select" id="manager-filter">
                        <option value="">Все менеджеры</option>
                        <option value="1">Иванов И.И.</option>
                        <option value="2">Петров П.П.</option>
                        <option value="3">Сидоров С.С.</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Приоритет</label>
                    <select class="filter-select" id="priority-filter">
                        <option value="">Все приоритеты</option>
                        <option value="high">Высокий</option>
                        <option value="medium">Средний</option>
                        <option value="low">Низкий</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Дата создания</label>
                    <select class="filter-select" id="date-filter">
                        <option value="">Все даты</option>
                        <option value="today">Сегодня</option>
                        <option value="week">За неделю</option>
                        <option value="month">За месяц</option>
                        <option value="quarter">За квартал</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Projects Section -->
        <div class="projects-section">
            <div class="projects-header">
                <h3 class="projects-title">Список проектов</h3>
                <div class="projects-actions">
                    <button class="btn btn-secondary" onclick="exportProjects()">
                        <i class="fas fa-download"></i>
                        Экспорт
                    </button>
                </div>
            </div>
            <div class="projects-grid" id="projects-grid">
                <!-- Project cards will be loaded here -->
                <div class="loading">
                    <div class="spinner"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sample project data
        const projects = [
            {
                id: 1,
                title: "Внедрение интернета в офис",
                status: "active",
                manager: "Иванов И.И.",
                client: "ООО Ромашка",
                budget: "₽2,500,000",
                progress: 75,
                priority: "high",
                startDate: "2024-01-15",
                endDate: "2024-03-15"
            },
            {
                id: 2,
                title: "Настройка корпоративной сети",
                status: "pending",
                manager: "Петров П.П.",
                client: "ИП Сидоров",
                budget: "₽1,800,000",
                progress: 30,
                priority: "medium",
                startDate: "2024-02-01",
                endDate: "2024-04-01"
            },
            {
                id: 3,
                title: "Модернизация серверного оборудования",
                status: "completed",
                manager: "Сидоров С.С.",
                client: "АО Технологии",
                budget: "₽5,200,000",
                progress: 100,
                priority: "high",
                startDate: "2023-11-01",
                endDate: "2024-01-31"
            },
            {
                id: 4,
                title: "Установка системы видеонаблюдения",
                status: "active",
                manager: "Иванов И.И.",
                client: "ООО Безопасность",
                budget: "₽3,100,000",
                progress: 60,
                priority: "medium",
                startDate: "2024-01-20",
                endDate: "2024-03-20"
            },
            {
                id: 5,
                title: "Настройка облачного хранилища",
                status: "cancelled",
                manager: "Петров П.П.",
                client: "ООО Облако",
                budget: "₽1,200,000",
                progress: 20,
                priority: "low",
                startDate: "2024-02-10",
                endDate: "2024-04-10"
            },
            {
                id: 6,
                title: "Интеграция CRM системы",
                status: "active",
                manager: "Сидоров С.С.",
                client: "ООО Продажи",
                budget: "₽4,500,000",
                progress: 45,
                priority: "high",
                startDate: "2024-01-05",
                endDate: "2024-05-05"
            }
        ];

        // Initialize charts
        function initializeCharts() {
            // Projects Chart
            const projectsCtx = document.getElementById('projects-chart').getContext('2d');
            new Chart(projectsCtx, {
                type: 'line',
                data: {
                    labels: ['Янв', 'Фев', 'Мар', 'Апр', 'Май', 'Июн'],
                    datasets: [{
                        label: 'Новые проекты',
                        data: [12, 19, 8, 15, 22, 18],
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        tension: 0.4,
                        fill: true
                    }, {
                        label: 'Завершенные проекты',
                        data: [8, 15, 12, 18, 20, 16],
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#cbd5e1'
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                color: '#94a3b8'
                            },
                            grid: {
                                color: '#334155'
                            }
                        },
                        y: {
                            ticks: {
                                color: '#94a3b8'
                            },
                            grid: {
                                color: '#334155'
                            }
                        }
                    }
                }
            });

            // Status Chart
            const statusCtx = document.getElementById('status-chart').getContext('2d');
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Активные', 'В ожидании', 'Завершенные', 'Отмененные'],
                    datasets: [{
                        data: [89, 15, 38, 5],
                        backgroundColor: [
                            '#8b5cf6',
                            '#f59e0b',
                            '#10b981',
                            '#ef4444'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#cbd5e1'
                            }
                        }
                    }
                }
            });
        }

        // Render project cards
        function renderProjects(projectsToRender = projects) {
            const grid = document.getElementById('projects-grid');
            
            if (projectsToRender.length === 0) {
                grid.innerHTML = '<div class="loading"><p>Проекты не найдены</p></div>';
                return;
            }

            grid.innerHTML = projectsToRender.map(project => `
                <div class="project-card">
                    <div class="project-header">
                        <div>
                            <h3 class="project-title">${project.title}</h3>
                        </div>
                        <div class="project-status status-${project.status}">
                            ${getStatusText(project.status)}
                        </div>
                    </div>
                    
                    <div class="project-info">
                        <div class="project-detail">
                            <div class="project-detail-label">Менеджер</div>
                            <div class="project-detail-value">${project.manager}</div>
                        </div>
                        <div class="project-detail">
                            <div class="project-detail-label">Клиент</div>
                            <div class="project-detail-value">${project.client}</div>
                        </div>
                        <div class="project-detail">
                            <div class="project-detail-label">Бюджет</div>
                            <div class="project-detail-value">${project.budget}</div>
                        </div>
                        <div class="project-detail">
                            <div class="project-detail-label">Приоритет</div>
                            <div class="project-detail-value">${getPriorityText(project.priority)}</div>
                        </div>
                    </div>
                    
                    <div class="project-progress">
                        <div class="progress-header">
                            <div class="progress-label">Прогресс</div>
                            <div class="progress-percentage">${project.progress}%</div>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: ${project.progress}%"></div>
                        </div>
                    </div>
                    
                    <div class="project-actions">
                        <button class="action-btn" onclick="viewProject(${project.id})">
                            <i class="fas fa-eye"></i>
                            Просмотр
                        </button>
                        <button class="action-btn" onclick="editProject(${project.id})">
                            <i class="fas fa-edit"></i>
                            Редактировать
                        </button>
                        <button class="action-btn" onclick="deleteProject(${project.id})">
                            <i class="fas fa-trash"></i>
                            Удалить
                        </button>
                    </div>
                </div>
            `).join('');
        }

        // Helper functions
        function getStatusText(status) {
            const statusMap = {
                'active': 'Активный',
                'pending': 'В ожидании',
                'completed': 'Завершен',
                'cancelled': 'Отменен'
            };
            return statusMap[status] || status;
        }

        function getPriorityText(priority) {
            const priorityMap = {
                'high': 'Высокий',
                'medium': 'Средний',
                'low': 'Низкий'
            };
            return priorityMap[priority] || priority;
        }

        // Filter functions
        function applyFilters() {
            const statusFilter = document.getElementById('status-filter').value;
            const managerFilter = document.getElementById('manager-filter').value;
            const priorityFilter = document.getElementById('priority-filter').value;
            const dateFilter = document.getElementById('date-filter').value;

            let filteredProjects = projects;

            if (statusFilter) {
                filteredProjects = filteredProjects.filter(p => p.status === statusFilter);
            }

            if (managerFilter) {
                filteredProjects = filteredProjects.filter(p => p.manager.includes(managerFilter));
            }

            if (priorityFilter) {
                filteredProjects = filteredProjects.filter(p => p.priority === priorityFilter);
            }

            renderProjects(filteredProjects);
        }

        // Action functions
        function createProject() {
            showNotification('Создание нового проекта...', 'info');
        }

        function viewProject(id) {
            showNotification(`Просмотр проекта #${id}`, 'info');
        }

        function editProject(id) {
            showNotification(`Редактирование проекта #${id}`, 'info');
        }

        function deleteProject(id) {
            if (confirm('Вы уверены, что хотите удалить этот проект?')) {
                showNotification(`Проект #${id} удален`, 'success');
            }
        }

        function exportProjects() {
            showNotification('Экспорт проектов...', 'info');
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
            initializeCharts();
            renderProjects();
            
            // Add event listeners to filters
            document.querySelectorAll('.filter-select').forEach(select => {
                select.addEventListener('change', applyFilters);
            });
        });
    </script>
</body>
</html>
