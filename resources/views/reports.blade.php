<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ростелеком Бизнес - Отчеты и аналитика</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns/dist/chartjs-adapter-date-fns.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/date-fns@2.29.3/index.min.js"></script>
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
        }

        .page-subtitle {
            font-size: 1.2rem;
            color: var(--text-secondary);
            max-width: 600px;
            margin: 0 auto;
        }

        /* Filters */
        .filters-section {
            background: var(--card-bg);
            border-radius: 1.5rem;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }

        .filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .filter-input {
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            background: var(--dark-bg);
            color: var(--text-primary);
            font-size: 0.9rem;
        }

        .filter-input:focus {
            outline: none;
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }

        .filter-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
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

        /* Charts Grid */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .chart-card {
            background: var(--card-bg);
            border-radius: 1.5rem;
            padding: 2rem;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .chart-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .chart-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .chart-actions {
            display: flex;
            gap: 0.5rem;
        }

        .chart-action {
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

        .chart-action:hover {
            background: var(--primary-purple);
            color: white;
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        /* KPI Cards */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .kpi-card {
            background: var(--card-bg);
            border-radius: 1.5rem;
            padding: 2rem;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
        }

        .kpi-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .kpi-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .kpi-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .kpi-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: white;
        }

        .kpi-value {
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .kpi-change {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .kpi-change.positive {
            color: var(--primary-green);
        }

        .kpi-change.negative {
            color: var(--primary-red);
        }

        .kpi-change.neutral {
            color: var(--text-muted);
        }

        /* Data Table */
        .table-section {
            background: var(--card-bg);
            border-radius: 1.5rem;
            padding: 2rem;
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .table-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--dark-bg);
            border-radius: 0.75rem;
            overflow: hidden;
        }

        .data-table th,
        .data-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .data-table th {
            background: rgba(139, 92, 246, 0.1);
            color: var(--text-primary);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.1em;
        }

        .data-table td {
            color: var(--text-secondary);
        }

        .data-table tr:hover {
            background: rgba(139, 92, 246, 0.05);
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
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
            background: rgba(139, 92, 246, 0.2);
            color: var(--primary-purple);
        }

        /* Export Section */
        .export-section {
            background: var(--card-bg);
            border-radius: 1.5rem;
            padding: 2rem;
            border: 1px solid var(--border-color);
            text-align: center;
        }

        .export-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-primary);
        }

        .export-description {
            color: var(--text-secondary);
            margin-bottom: 2rem;
        }

        .export-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-export {
            padding: 1rem 2rem;
            border-radius: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            min-width: 150px;
            justify-content: center;
        }

        .btn-excel {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .btn-pdf {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }

        .btn-csv {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
        }

        .btn-export:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
            
            .filters-grid {
                grid-template-columns: 1fr;
            }
            
            .page-title {
                font-size: 2rem;
            }
            
            .export-buttons {
                flex-direction: column;
                align-items: center;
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
                <i class="fas fa-chart-line"></i>
                Отчеты и аналитика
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
                <a href="{{ route('reports') }}" class="nav-button active">
                    <i class="fas fa-chart-bar"></i>
                    Отчеты
                </a>
                <a href="{{ route('main') }}" class="nav-button">
                    <i class="fas fa-home"></i>
                    Главная
                </a>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Отчеты и аналитика</h1>
            <p class="page-subtitle">
                Детальная аналитика по всем проектам с интерактивными графиками и возможностью экспорта данных
            </p>
        </div>

        <!-- Filters -->
        <div class="filters-section">
            <div class="filters-grid">
                <div class="filter-group">
                    <label class="filter-label">Период</label>
                    <select class="filter-input" id="period-filter">
                        <option value="week">Неделя</option>
                        <option value="month" selected>Месяц</option>
                        <option value="quarter">Квартал</option>
                        <option value="year">Год</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Менеджер</label>
                    <select class="filter-input" id="manager-filter">
                        <option value="">Все менеджеры</option>
                        <option value="1">Иванов И.И.</option>
                        <option value="2">Петров П.П.</option>
                        <option value="3">Сидоров С.С.</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Услуга</label>
                    <select class="filter-input" id="service-filter">
                        <option value="">Все услуги</option>
                        <option value="1">Интернет для бизнеса</option>
                        <option value="2">Телефония</option>
                        <option value="3">Облачные решения</option>
                        <option value="4">Кибербезопасность</option>
                        <option value="5">IT-консалтинг</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Этап</label>
                    <select class="filter-input" id="stage-filter">
                        <option value="">Все этапы</option>
                        <option value="1">Инициация</option>
                        <option value="2">Планирование</option>
                        <option value="3">Выполнение</option>
                        <option value="4">Контроль</option>
                        <option value="5">Завершение</option>
                        <option value="6">На паузе</option>
                    </select>
                </div>
            </div>
            <div class="filter-buttons">
                <button class="btn btn-primary" onclick="applyFilters()">
                    <i class="fas fa-filter"></i>
                    Применить фильтры
                </button>
                <button class="btn btn-secondary" onclick="resetFilters()">
                    <i class="fas fa-undo"></i>
                    Сбросить
                </button>
                </div>
            </div>

        <!-- KPI Cards -->
        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-header">
                    <div class="kpi-title">Общая выручка</div>
                    <div class="kpi-icon" style="background: var(--gradient-primary);">
                        <i class="fas fa-ruble-sign"></i>
                        </div>
                            </div>
                <div class="kpi-value" id="total-revenue">₽2,847,500</div>
                <div class="kpi-change positive">
                    <i class="fas fa-arrow-up"></i>
                    +12.5% за месяц
                            </div>
                            </div>
            
            <div class="kpi-card">
                <div class="kpi-header">
                    <div class="kpi-title">Активные проекты</div>
                    <div class="kpi-icon" style="background: var(--gradient-secondary);">
                        <i class="fas fa-project-diagram"></i>
                            </div>
                        </div>
                <div class="kpi-value" id="active-projects">89</div>
                <div class="kpi-change positive">
                    <i class="fas fa-arrow-up"></i>
                    +5 за неделю
                </div>
                        </div>
            
            <div class="kpi-card">
                <div class="kpi-header">
                    <div class="kpi-title">Средняя стоимость</div>
                    <div class="kpi-icon" style="background: linear-gradient(135deg, var(--primary-green), #059669);">
                        <i class="fas fa-calculator"></i>
                    </div>
                </div>
                <div class="kpi-value" id="avg-cost">₽32,000</div>
                <div class="kpi-change neutral">
                    <i class="fas fa-minus"></i>
                    Без изменений
                        </div>
                            </div>
            
            <div class="kpi-card">
                <div class="kpi-header">
                    <div class="kpi-title">Время выполнения</div>
                    <div class="kpi-icon" style="background: linear-gradient(135deg, var(--primary-yellow), #d97706);">
                        <i class="fas fa-clock"></i>
                            </div>
                            </div>
                <div class="kpi-value" id="avg-time">18.5 дн.</div>
                <div class="kpi-change negative">
                    <i class="fas fa-arrow-down"></i>
                    -2.3 дня
                            </div>
                        </div>
        </div>

        <!-- Charts Grid -->
        <div class="charts-grid">
            <!-- Revenue Chart -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Динамика выручки</h3>
                    <div class="chart-actions">
                        <button class="chart-action" onclick="downloadChart('revenue-chart')">
                            <i class="fas fa-download"></i>
                        </button>
                        <button class="chart-action" onclick="fullscreenChart('revenue-chart')">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="revenue-chart"></canvas>
                        </div>
                    </div>

            <!-- Projects by Stage Chart -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Проекты по этапам</h3>
                    <div class="chart-actions">
                        <button class="chart-action" onclick="downloadChart('stages-chart')">
                            <i class="fas fa-download"></i>
                        </button>
                        <button class="chart-action" onclick="fullscreenChart('stages-chart')">
                            <i class="fas fa-expand"></i>
                        </button>
                        </div>
                            </div>
                <div class="chart-container">
                    <canvas id="stages-chart"></canvas>
                            </div>
                            </div>

            <!-- Managers Performance Chart -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Производительность менеджеров</h3>
                    <div class="chart-actions">
                        <button class="chart-action" onclick="downloadChart('managers-chart')">
                            <i class="fas fa-download"></i>
                        </button>
                        <button class="chart-action" onclick="fullscreenChart('managers-chart')">
                            <i class="fas fa-expand"></i>
                        </button>
                            </div>
                        </div>
                <div class="chart-container">
                    <canvas id="managers-chart"></canvas>
                </div>
                        </div>

            <!-- Services Distribution Chart -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Распределение по услугам</h3>
                    <div class="chart-actions">
                        <button class="chart-action" onclick="downloadChart('services-chart')">
                            <i class="fas fa-download"></i>
                        </button>
                        <button class="chart-action" onclick="fullscreenChart('services-chart')">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="services-chart"></canvas>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="table-section">
            <div class="table-header">
                <h3 class="table-title">Детальная таблица проектов</h3>
                <button class="btn btn-secondary" onclick="refreshTable()">
                    <i class="fas fa-sync-alt"></i>
                    Обновить
                </button>
            </div>
            <div class="table-container">
                <table class="data-table" id="projects-table">
                    <thead>
                        <tr>
                            <th>Проект</th>
                            <th>Клиент</th>
                            <th>Менеджер</th>
                            <th>Услуга</th>
                            <th>Этап</th>
                            <th>Выручка</th>
                            <th>Дата начала</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody id="projects-table-body">
                        <tr>
                            <td>Внедрение корпоративного интернета</td>
                            <td>ООО ТехноПром</td>
                            <td>Иванов И.И.</td>
                            <td>Интернет для бизнеса</td>
                            <td>Выполнение</td>
                            <td>₽150,000</td>
                            <td>01.10.2024</td>
                            <td><span class="status-badge status-active">Активный</span></td>
                        </tr>
                        <tr>
                            <td>Настройка корпоративной телефонии</td>
                            <td>АО СтройМаш</td>
                            <td>Петров П.П.</td>
                            <td>Телефония</td>
                            <td>Планирование</td>
                            <td>₽80,000</td>
                            <td>15.10.2024</td>
                            <td><span class="status-badge status-pending">В работе</span></td>
                        </tr>
                        <tr>
                            <td>Миграция в облако</td>
                            <td>ЗАО ФинансГрупп</td>
                            <td>Иванов И.И.</td>
                            <td>Облачные решения</td>
                            <td>Завершение</td>
                            <td>₽300,000</td>
                            <td>01.09.2024</td>
                            <td><span class="status-badge status-completed">Завершен</span></td>
                        </tr>
                    </tbody>
                </table>
                    </div>
                </div>

        <!-- Export Section -->
        <div class="export-section">
            <h3 class="export-title">Экспорт данных</h3>
            <p class="export-description">
                Выгрузите отчеты в различных форматах для дальнейшего анализа и презентаций
            </p>
            <div class="export-buttons">
                <button class="btn-export btn-excel" onclick="exportData('xlsx')">
                    <i class="fas fa-file-excel"></i>
                    Excel (XLSX)
                </button>
                <button class="btn-export btn-pdf" onclick="exportData('pdf')">
                    <i class="fas fa-file-pdf"></i>
                    PDF отчет
                </button>
                <button class="btn-export btn-csv" onclick="exportData('csv')">
                    <i class="fas fa-file-csv"></i>
                    CSV данные
                </button>
    </div>
        </div>
    </div>

    <script>
        // Chart configurations
        const chartConfigs = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: '#cbd5e1',
                        font: {
                            family: 'Inter'
                        }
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
        };

        // Initialize charts
        function initializeCharts() {
            // Revenue Chart
            const revenueCtx = document.getElementById('revenue-chart').getContext('2d');
            new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: ['Янв', 'Фев', 'Мар', 'Апр', 'Май', 'Июн', 'Июл', 'Авг', 'Сен', 'Окт'],
                    datasets: [{
                        label: 'Выручка',
                        data: [1200000, 1350000, 1500000, 1800000, 2000000, 2200000, 2400000, 2600000, 2800000, 2847500],
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    ...chartConfigs,
                    plugins: {
                        ...chartConfigs.plugins,
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Выручка: ₽' + new Intl.NumberFormat('ru-RU').format(context.parsed.y);
                                }
                            }
                        }
                    }
                }
            });

            // Stages Chart
            const stagesCtx = document.getElementById('stages-chart').getContext('2d');
            new Chart(stagesCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Инициация', 'Планирование', 'Выполнение', 'Контроль', 'Завершение', 'На паузе'],
                    datasets: [{
                        data: [23, 45, 89, 34, 78, 12],
                        backgroundColor: [
                            '#8b5cf6',
                            '#3b82f6',
                            '#10b981',
                            '#f59e0b',
                            '#ef4444',
                            '#6b7280'
                        ]
                    }]
                },
                options: {
                    ...chartConfigs,
                    plugins: {
                        ...chartConfigs.plugins,
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((context.parsed / total) * 100).toFixed(1);
                                    return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                                }
                            }
                        }
                    }
                }
            });

            // Managers Chart
            const managersCtx = document.getElementById('managers-chart').getContext('2d');
            new Chart(managersCtx, {
                type: 'bar',
                data: {
                    labels: ['Иванов И.И.', 'Петров П.П.', 'Сидоров С.С.', 'Козлов К.К.', 'Волкова В.В.'],
                    datasets: [{
                        label: 'Выручка',
                        data: [850000, 720000, 680000, 450000, 380000],
                        backgroundColor: 'rgba(139, 92, 246, 0.8)',
                        borderColor: '#8b5cf6',
                        borderWidth: 2
                    }]
                },
                options: {
                    ...chartConfigs,
                    plugins: {
                        ...chartConfigs.plugins,
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Выручка: ₽' + new Intl.NumberFormat('ru-RU').format(context.parsed.y);
                                }
                            }
                        }
                    }
                }
            });

            // Services Chart
            const servicesCtx = document.getElementById('services-chart').getContext('2d');
            new Chart(servicesCtx, {
                type: 'polarArea',
                data: {
                    labels: ['Интернет', 'Телефония', 'Облачные решения', 'Кибербезопасность', 'IT-консалтинг'],
                    datasets: [{
                        data: [1245000, 890000, 456000, 256500, 156000],
                        backgroundColor: [
                            'rgba(139, 92, 246, 0.8)',
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(239, 68, 68, 0.8)'
                        ]
                    }]
                },
                options: {
                    ...chartConfigs,
                    plugins: {
                        ...chartConfigs.plugins,
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ₽' + new Intl.NumberFormat('ru-RU').format(context.parsed);
                                }
                            }
                        }
                    }
                }
            });
        }

        // Filter functions
        function applyFilters() {
            const period = document.getElementById('period-filter').value;
            const manager = document.getElementById('manager-filter').value;
            const service = document.getElementById('service-filter').value;
            const stage = document.getElementById('stage-filter').value;

            // Show loading
            showLoading();

            // Simulate API call
            setTimeout(() => {
                updateCharts(period, manager, service, stage);
                updateTable(period, manager, service, stage);
                hideLoading();
                showNotification('Фильтры применены успешно!', 'success');
            }, 1000);
        }

        function resetFilters() {
            document.getElementById('period-filter').value = 'month';
            document.getElementById('manager-filter').value = '';
            document.getElementById('service-filter').value = '';
            document.getElementById('stage-filter').value = '';
            
            applyFilters();
        }

        function updateCharts(period, manager, service, stage) {
            // Update chart data based on filters
            // This would typically make an API call to get filtered data
            console.log('Updating charts with filters:', { period, manager, service, stage });
        }

        function updateTable(period, manager, service, stage) {
            // Update table data based on filters
            console.log('Updating table with filters:', { period, manager, service, stage });
        }

        // Chart actions
        function downloadChart(chartId) {
            const canvas = document.getElementById(chartId);
            const link = document.createElement('a');
            link.download = chartId + '.png';
            link.href = canvas.toDataURL();
            link.click();
            showNotification('График загружен!', 'success');
        }

        function fullscreenChart(chartId) {
            // Implement fullscreen functionality
            showNotification('Полноэкранный режим в разработке', 'info');
        }

        // Export functions
        function exportData(format) {
            showLoading();
            
            setTimeout(() => {
                hideLoading();
                showNotification(`Данные экспортированы в формате ${format.toUpperCase()}!`, 'success');
            }, 2000);
        }

        function refreshTable() {
            showLoading();
            
            setTimeout(() => {
                hideLoading();
                showNotification('Таблица обновлена!', 'success');
            }, 1000);
        }

        // Utility functions
        function showLoading() {
            const loadingDiv = document.createElement('div');
            loadingDiv.className = 'loading';
            loadingDiv.innerHTML = '<div class="spinner"></div>';
            loadingDiv.id = 'loading-overlay';
            loadingDiv.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(15, 23, 42, 0.8);
                backdrop-filter: blur(10px);
                z-index: 9999;
                display: flex;
                justify-content: center;
                align-items: center;
            `;
            document.body.appendChild(loadingDiv);
        }

        function hideLoading() {
            const loadingDiv = document.getElementById('loading-overlay');
            if (loadingDiv) {
                loadingDiv.remove();
            }
        }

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

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', () => {
            initializeCharts();
        });
    </script>
</body>
</html>