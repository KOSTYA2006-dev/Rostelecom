<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ростелеком Бизнес - Календарь проектов</title>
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

        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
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
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Calendar Controls */
        .calendar-controls {
            background: var(--card-bg);
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .calendar-nav {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .nav-btn {
            width: 2.5rem;
            height: 2.5rem;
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

        .nav-btn:hover {
            background: var(--primary-purple);
            color: white;
        }

        .current-month {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            min-width: 200px;
            text-align: center;
        }

        .view-controls {
            display: flex;
            gap: 0.5rem;
        }

        .view-btn {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .view-btn.active {
            background: var(--primary-purple);
            color: white;
        }

        .view-btn:hover:not(.active) {
            background: rgba(255, 255, 255, 0.2);
            color: var(--text-primary);
        }

        /* Calendar Grid */
        .calendar-container {
            background: var(--card-bg);
            border-radius: 1rem;
            border: 1px solid var(--border-color);
            overflow: hidden;
        }

        .calendar-header {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            background: rgba(139, 92, 246, 0.1);
        }

        .calendar-header-cell {
            padding: 1rem;
            text-align: center;
            font-weight: 700;
            color: var(--text-primary);
            border-right: 1px solid var(--border-color);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .calendar-header-cell:last-child {
            border-right: none;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            min-height: 600px;
        }

        .calendar-day {
            border-right: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
            padding: 0.5rem;
            min-height: 120px;
            position: relative;
            transition: all 0.3s ease;
        }

        .calendar-day:last-child {
            border-right: none;
        }

        .calendar-day:hover {
            background: rgba(139, 92, 246, 0.05);
        }

        .calendar-day.other-month {
            background: rgba(255, 255, 255, 0.02);
            color: var(--text-muted);
        }

        .calendar-day.today {
            background: rgba(139, 92, 246, 0.1);
            border: 2px solid var(--primary-purple);
        }

        .calendar-day.selected {
            background: rgba(139, 92, 246, 0.2);
        }

        .day-number {
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .day-events {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .event-item {
            background: var(--primary-purple);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.7rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .event-item:hover {
            transform: scale(1.05);
            box-shadow: 0 2px 8px rgba(139, 92, 246, 0.3);
        }

        .event-item.priority-high {
            background: var(--primary-red);
        }

        .event-item.priority-medium {
            background: var(--primary-yellow);
            color: var(--dark-bg);
        }

        .event-item.priority-low {
            background: var(--primary-green);
        }

        .event-item.type-meeting {
            background: var(--primary-blue);
        }

        .event-item.type-deadline {
            background: var(--primary-orange);
        }

        .more-events {
            font-size: 0.7rem;
            color: var(--text-muted);
            text-align: center;
            margin-top: 0.25rem;
            cursor: pointer;
        }

        .more-events:hover {
            color: var(--primary-purple);
        }

        /* Event Modal */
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
        }

        .modal.active .modal-content {
            transform: scale(1);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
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

        .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            background: var(--dark-bg);
            color: var(--text-primary);
            font-size: 0.9rem;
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

        .modal-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }

        /* Event Details */
        .event-details {
            background: var(--card-bg);
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }

        .event-details-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .event-details-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .event-details-actions {
            display: flex;
            gap: 0.5rem;
        }

        .event-details-action {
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

        .event-details-action:hover {
            background: var(--primary-purple);
            color: white;
        }

        .event-details-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .event-detail-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .event-detail-label {
            font-size: 0.8rem;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .event-detail-value {
            color: var(--text-primary);
            font-weight: 500;
        }

        /* Filters */
        .filters-section {
            background: var(--card-bg);
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }

        .filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
            font-size: 0.9rem;
        }

        .filter-input {
            padding: 0.5rem;
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            background: var(--dark-bg);
            color: var(--text-primary);
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .calendar-controls {
                flex-direction: column;
                align-items: stretch;
            }
            
            .calendar-nav {
                justify-content: center;
            }
            
            .view-controls {
                justify-content: center;
            }
            
            .filters-grid {
                grid-template-columns: 1fr;
            }
            
            .form-row {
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
                <i class="fas fa-calendar-alt"></i>
                Календарь проектов
            </div>
            <div class="header-actions">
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
                    <a href="{{ route('calendar') }}" class="nav-button active">
                        <i class="fas fa-calendar-alt"></i>
                        Календарь
                    </a>
                </div>
                <button class="btn btn-primary" onclick="openAddEventModal()">
                    <i class="fas fa-plus"></i>
                    Новое событие
                </button>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="container">
        <!-- Filters -->
        <div class="filters-section">
            <div class="filters-grid">
                <div class="filter-group">
                    <label class="filter-label">Тип события</label>
                    <select class="filter-input" id="event-type-filter">
                        <option value="">Все типы</option>
                        <option value="meeting">Встреча</option>
                        <option value="deadline">Дедлайн</option>
                        <option value="milestone">Веха</option>
                        <option value="task">Задача</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Приоритет</label>
                    <select class="filter-input" id="priority-filter">
                        <option value="">Все приоритеты</option>
                        <option value="high">Высокий</option>
                        <option value="medium">Средний</option>
                        <option value="low">Низкий</option>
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
                    <label class="filter-label">Проект</label>
                    <select class="filter-input" id="project-filter">
                        <option value="">Все проекты</option>
                        <option value="1">Внедрение интернета</option>
                        <option value="2">IP-телефония</option>
                        <option value="3">Миграция в облако</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Calendar Controls -->
        <div class="calendar-controls">
            <div class="calendar-nav">
                <button class="nav-btn" onclick="previousMonth()">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="current-month" id="current-month">Октябрь 2024</div>
                <button class="nav-btn" onclick="nextMonth()">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            <div class="view-controls">
                <button class="view-btn active" onclick="setView('month')">Месяц</button>
                <button class="view-btn" onclick="setView('week')">Неделя</button>
                <button class="view-btn" onclick="setView('day')">День</button>
            </div>
        </div>

        <!-- Calendar Grid -->
        <div class="calendar-container">
            <div class="calendar-header">
                <div class="calendar-header-cell">Пн</div>
                <div class="calendar-header-cell">Вт</div>
                <div class="calendar-header-cell">Ср</div>
                <div class="calendar-header-cell">Чт</div>
                <div class="calendar-header-cell">Пт</div>
                <div class="calendar-header-cell">Сб</div>
                <div class="calendar-header-cell">Вс</div>
            </div>
            <div class="calendar-grid" id="calendar-grid">
                <!-- Calendar days will be generated by JavaScript -->
            </div>
        </div>

        <!-- Event Details -->
        <div class="event-details" id="event-details" style="display: none;">
            <div class="event-details-header">
                <h3 class="event-details-title" id="event-details-title">Детали события</h3>
                <div class="event-details-actions">
                    <button class="event-details-action" onclick="editEvent()">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="event-details-action" onclick="deleteEvent()">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="event-details-content" id="event-details-content">
                <!-- Event details will be populated by JavaScript -->
            </div>
        </div>
    </div>

    <!-- Add/Edit Event Modal -->
    <div class="modal" id="event-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modal-title">Новое событие</h3>
                <button class="modal-close" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="event-form">
                <div class="form-group">
                    <label class="form-label">Название события</label>
                    <input type="text" class="form-input" id="event-title" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Описание</label>
                    <textarea class="form-input form-textarea" id="event-description"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Дата начала</label>
                        <input type="date" class="form-input" id="event-start-date" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Время начала</label>
                        <input type="time" class="form-input" id="event-start-time">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Дата окончания</label>
                        <input type="date" class="form-input" id="event-end-date">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Время окончания</label>
                        <input type="time" class="form-input" id="event-end-time">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Тип события</label>
                        <select class="form-select" id="event-type" required>
                            <option value="meeting">Встреча</option>
                            <option value="deadline">Дедлайн</option>
                            <option value="milestone">Веха</option>
                            <option value="task">Задача</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Приоритет</label>
                        <select class="form-select" id="event-priority" required>
                            <option value="low">Низкий</option>
                            <option value="medium" selected>Средний</option>
                            <option value="high">Высокий</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Проект</label>
                    <select class="form-select" id="event-project">
                        <option value="">Выберите проект</option>
                        <option value="1">Внедрение интернета</option>
                        <option value="2">IP-телефония</option>
                        <option value="3">Миграция в облако</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Ответственный</label>
                    <select class="form-select" id="event-assignee" required>
                        <option value="">Выберите ответственного</option>
                        <option value="1">Иванов И.И.</option>
                        <option value="2">Петров П.П.</option>
                        <option value="3">Сидоров С.С.</option>
                    </select>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Отмена</button>
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentDate = new Date();
        let currentView = 'month';
        let currentEditingId = null;
        let events = [
            {
                id: 1,
                title: 'Презентация проекта',
                description: 'Презентация нового проекта клиенту',
                startDate: '2024-10-15',
                startTime: '10:00',
                endDate: '2024-10-15',
                endTime: '11:30',
                type: 'meeting',
                priority: 'high',
                project: '1',
                assignee: '1'
            },
            {
                id: 2,
                title: 'Дедлайн по проекту',
                description: 'Срок сдачи первой версии',
                startDate: '2024-10-20',
                startTime: '18:00',
                endDate: '2024-10-20',
                endTime: '18:00',
                type: 'deadline',
                priority: 'high',
                project: '2',
                assignee: '2'
            },
            {
                id: 3,
                title: 'Техническая встреча',
                description: 'Обсуждение технических деталей',
                startDate: '2024-10-18',
                startTime: '14:00',
                endDate: '2024-10-18',
                endTime: '15:30',
                type: 'meeting',
                priority: 'medium',
                project: '3',
                assignee: '3'
            },
            {
                id: 4,
                title: 'Веха проекта',
                description: 'Завершение этапа планирования',
                startDate: '2024-10-25',
                startTime: '12:00',
                endDate: '2024-10-25',
                endTime: '12:00',
                type: 'milestone',
                priority: 'medium',
                project: '1',
                assignee: '1'
            }
        ];

        // Initialize calendar
        function initializeCalendar() {
            renderCalendar();
            applyFilters();
        }

        function renderCalendar() {
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            
            // Update month display
            const monthNames = [
                'Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь',
                'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'
            ];
            document.getElementById('current-month').textContent = `${monthNames[month]} ${year}`;

            // Get first day of month and number of days
            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month + 1, 0);
            const daysInMonth = lastDay.getDate();
            const startingDayOfWeek = (firstDay.getDay() + 6) % 7; // Convert Sunday=0 to Monday=0

            // Clear calendar grid
            const calendarGrid = document.getElementById('calendar-grid');
            calendarGrid.innerHTML = '';

            // Add empty cells for days before month starts
            for (let i = 0; i < startingDayOfWeek; i++) {
                const dayElement = createDayElement(null, true);
                calendarGrid.appendChild(dayElement);
            }

            // Add days of the month
            for (let day = 1; day <= daysInMonth; day++) {
                const dayDate = new Date(year, month, day);
                const dayElement = createDayElement(dayDate, false);
                calendarGrid.appendChild(dayElement);
            }

            // Add empty cells to complete the grid
            const totalCells = calendarGrid.children.length;
            const remainingCells = 42 - totalCells; // 6 weeks * 7 days
            for (let i = 0; i < remainingCells; i++) {
                const dayElement = createDayElement(null, true);
                calendarGrid.appendChild(dayElement);
            }
        }

        function createDayElement(date, isOtherMonth) {
            const dayElement = document.createElement('div');
            dayElement.className = 'calendar-day';
            
            if (isOtherMonth) {
                dayElement.classList.add('other-month');
            } else {
                const dayNumber = date.getDate();
                dayElement.innerHTML = `<div class="day-number">${dayNumber}</div>`;
                
                // Check if it's today
                const today = new Date();
                if (date.toDateString() === today.toDateString()) {
                    dayElement.classList.add('today');
                }

                // Add events for this day
                const dayEvents = getEventsForDate(date);
                if (dayEvents.length > 0) {
                    const eventsContainer = document.createElement('div');
                    eventsContainer.className = 'day-events';
                    
                    // Show first 3 events
                    const eventsToShow = dayEvents.slice(0, 3);
                    eventsToShow.forEach(event => {
                        const eventElement = document.createElement('div');
                        eventElement.className = `event-item ${event.type} priority-${event.priority}`;
                        eventElement.textContent = event.title;
                        eventElement.onclick = () => showEventDetails(event);
                        eventsContainer.appendChild(eventElement);
                    });
                    
                    // Show "more" indicator if there are more events
                    if (dayEvents.length > 3) {
                        const moreElement = document.createElement('div');
                        moreElement.className = 'more-events';
                        moreElement.textContent = `+${dayEvents.length - 3} еще`;
                        moreElement.onclick = () => showAllEventsForDay(date, dayEvents);
                        eventsContainer.appendChild(moreElement);
                    }
                    
                    dayElement.appendChild(eventsContainer);
                }

                // Add click handler for adding events
                dayElement.onclick = () => addEventToDay(date);
            }
            
            return dayElement;
        }

        function getEventsForDate(date) {
            const dateString = date.toISOString().split('T')[0];
            return events.filter(event => event.startDate === dateString);
        }

        function showEventDetails(event) {
            const detailsElement = document.getElementById('event-details');
            const titleElement = document.getElementById('event-details-title');
            const contentElement = document.getElementById('event-details-content');
            
            titleElement.textContent = event.title;
            
            const projectNames = {
                '1': 'Внедрение интернета',
                '2': 'IP-телефония',
                '3': 'Миграция в облако'
            };
            
            const assigneeNames = {
                '1': 'Иванов И.И.',
                '2': 'Петров П.П.',
                '3': 'Сидоров С.С.'
            };
            
            const typeNames = {
                'meeting': 'Встреча',
                'deadline': 'Дедлайн',
                'milestone': 'Веха',
                'task': 'Задача'
            };
            
            const priorityNames = {
                'high': 'Высокий',
                'medium': 'Средний',
                'low': 'Низкий'
            };
            
            contentElement.innerHTML = `
                <div class="event-detail-item">
                    <div class="event-detail-label">Описание</div>
                    <div class="event-detail-value">${event.description || 'Нет описания'}</div>
                </div>
                <div class="event-detail-item">
                    <div class="event-detail-label">Дата и время</div>
                    <div class="event-detail-value">${formatDateTime(event.startDate, event.startTime)}</div>
                </div>
                <div class="event-detail-item">
                    <div class="event-detail-label">Тип</div>
                    <div class="event-detail-value">${typeNames[event.type]}</div>
                </div>
                <div class="event-detail-item">
                    <div class="event-detail-label">Приоритет</div>
                    <div class="event-detail-value">${priorityNames[event.priority]}</div>
                </div>
                <div class="event-detail-item">
                    <div class="event-detail-label">Проект</div>
                    <div class="event-detail-value">${projectNames[event.project] || 'Не указан'}</div>
                </div>
                <div class="event-detail-item">
                    <div class="event-detail-label">Ответственный</div>
                    <div class="event-detail-value">${assigneeNames[event.assignee]}</div>
                </div>
            `;
            
            detailsElement.style.display = 'block';
            currentEditingId = event.id;
        }

        function formatDateTime(date, time) {
            const dateObj = new Date(date);
            const formattedDate = dateObj.toLocaleDateString('ru-RU', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
            return `${formattedDate} ${time || ''}`;
        }

        function showAllEventsForDay(date, dayEvents) {
            // Show modal with all events for the day
            showNotification(`Показать все события за ${date.toLocaleDateString('ru-RU')}`, 'info');
        }

        function addEventToDay(date) {
            openAddEventModal();
            document.getElementById('event-start-date').value = date.toISOString().split('T')[0];
        }

        // Navigation functions
        function previousMonth() {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar();
        }

        function nextMonth() {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar();
        }

        function setView(view) {
            currentView = view;
            document.querySelectorAll('.view-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            renderCalendar();
        }

        // Modal functions
        function openAddEventModal() {
            currentEditingId = null;
            document.getElementById('modal-title').textContent = 'Новое событие';
            document.getElementById('event-form').reset();
            document.getElementById('event-modal').classList.add('active');
        }

        function editEvent() {
            if (currentEditingId) {
                const event = events.find(e => e.id === currentEditingId);
                if (event) {
                    document.getElementById('modal-title').textContent = 'Редактировать событие';
                    document.getElementById('event-title').value = event.title;
                    document.getElementById('event-description').value = event.description || '';
                    document.getElementById('event-start-date').value = event.startDate;
                    document.getElementById('event-start-time').value = event.startTime || '';
                    document.getElementById('event-end-date').value = event.endDate || '';
                    document.getElementById('event-end-time').value = event.endTime || '';
                    document.getElementById('event-type').value = event.type;
                    document.getElementById('event-priority').value = event.priority;
                    document.getElementById('event-project').value = event.project || '';
                    document.getElementById('event-assignee').value = event.assignee;
                    document.getElementById('event-modal').classList.add('active');
                }
            }
        }

        function deleteEvent() {
            if (currentEditingId && confirm('Вы уверены, что хотите удалить это событие?')) {
                events = events.filter(e => e.id !== currentEditingId);
                document.getElementById('event-details').style.display = 'none';
                renderCalendar();
                showNotification('Событие удалено', 'success');
            }
        }

        function closeModal() {
            document.getElementById('event-modal').classList.remove('active');
        }

        // Form handling
        document.getElementById('event-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = {
                title: document.getElementById('event-title').value,
                description: document.getElementById('event-description').value,
                startDate: document.getElementById('event-start-date').value,
                startTime: document.getElementById('event-start-time').value,
                endDate: document.getElementById('event-end-date').value,
                endTime: document.getElementById('event-end-time').value,
                type: document.getElementById('event-type').value,
                priority: document.getElementById('event-priority').value,
                project: document.getElementById('event-project').value,
                assignee: document.getElementById('event-assignee').value
            };

            if (currentEditingId) {
                // Update existing event
                const eventIndex = events.findIndex(e => e.id === currentEditingId);
                if (eventIndex !== -1) {
                    events[eventIndex] = { ...events[eventIndex], ...formData };
                    showNotification('Событие обновлено', 'success');
                }
            } else {
                // Create new event
                const newEvent = {
                    id: Date.now(),
                    ...formData
                };
                events.push(newEvent);
                showNotification('Событие создано', 'success');
            }
            
            closeModal();
            renderCalendar();
        });

        // Filter functions
        function applyFilters() {
            const eventTypeFilter = document.getElementById('event-type-filter').value;
            const priorityFilter = document.getElementById('priority-filter').value;
            const managerFilter = document.getElementById('manager-filter').value;
            const projectFilter = document.getElementById('project-filter').value;

            // Apply filters to events display
            renderCalendar();
        }

        // Event listeners for filters
        document.getElementById('event-type-filter').addEventListener('change', applyFilters);
        document.getElementById('priority-filter').addEventListener('change', applyFilters);
        document.getElementById('manager-filter').addEventListener('change', applyFilters);
        document.getElementById('project-filter').addEventListener('change', applyFilters);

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

        // Close modal on outside click
        document.getElementById('event-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', () => {
            initializeCalendar();
        });
    </script>
</body>
</html>
