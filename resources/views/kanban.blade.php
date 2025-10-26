<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ростелеком Бизнес - Канбан доска</title>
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
            overflow-x: auto;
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

        /* Kanban Board */
        .kanban-board {
            display: flex;
            gap: 1.5rem;
            overflow-x: auto;
            padding-bottom: 1rem;
            min-height: calc(100vh - 200px);
        }

        .kanban-column {
            min-width: 320px;
            background: var(--card-bg);
            border-radius: 1rem;
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            max-height: calc(100vh - 150px);
        }

        .column-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(139, 92, 246, 0.05);
        }

        .column-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .column-count {
            background: var(--primary-purple);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .column-actions {
            display: flex;
            gap: 0.5rem;
        }

        .column-action {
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

        .column-action:hover {
            background: var(--primary-purple);
            color: white;
        }

        .column-content {
            flex: 1;
            padding: 1rem;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .add-card-btn {
            width: 100%;
            padding: 1rem;
            border: 2px dashed var(--border-color);
            border-radius: 0.75rem;
            background: transparent;
            color: var(--text-muted);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .add-card-btn:hover {
            border-color: var(--primary-purple);
            color: var(--primary-purple);
            background: rgba(139, 92, 246, 0.05);
        }

        /* Project Cards */
        .project-card {
            background: var(--dark-bg);
            border: 1px solid var(--border-color);
            border-radius: 0.75rem;
            padding: 1.5rem;
            cursor: grab;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .project-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-purple);
        }

        .project-card.dragging {
            opacity: 0.5;
            transform: rotate(5deg);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .card-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .card-priority {
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .priority-high {
            background: rgba(239, 68, 68, 0.2);
            color: var(--primary-red);
        }

        .priority-medium {
            background: rgba(245, 158, 11, 0.2);
            color: var(--primary-yellow);
        }

        .priority-low {
            background: rgba(16, 185, 129, 0.2);
            color: var(--primary-green);
        }

        .card-description {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .card-client {
            font-size: 0.8rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .card-revenue {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--primary-green);
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-assignee {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .assignee-avatar {
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 600;
            color: white;
        }

        .assignee-name {
            font-size: 0.8rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .card-actions {
            display: flex;
            gap: 0.5rem;
        }

        .card-action {
            width: 1.5rem;
            height: 1.5rem;
            border-radius: 0.25rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.7rem;
        }

        .card-action:hover {
            background: var(--primary-purple);
            color: white;
        }

        .card-progress {
            margin-bottom: 1rem;
        }

        .progress-bar {
            width: 100%;
            height: 0.5rem;
            background: var(--border-color);
            border-radius: 0.25rem;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: var(--gradient-primary);
            border-radius: 0.25rem;
            transition: width 0.3s ease;
        }

        .progress-text {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
        }

        .card-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .card-tag {
            padding: 0.25rem 0.5rem;
            background: rgba(139, 92, 246, 0.2);
            color: var(--primary-purple);
            border-radius: 0.5rem;
            font-size: 0.7rem;
            font-weight: 600;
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

        .modal-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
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
            .kanban-board {
                flex-direction: column;
            }
            
            .kanban-column {
                min-width: 100%;
            }
            
            .filters-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Drag and Drop Styles */
        .kanban-column.drag-over {
            background: rgba(139, 92, 246, 0.1);
            border-color: var(--primary-purple);
        }

        .project-card.drag-over {
            border-color: var(--primary-green);
            background: rgba(16, 185, 129, 0.1);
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
                <i class="fas fa-columns"></i>
                Канбан доска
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
                    <a href="{{ route('kanban') }}" class="nav-button active">
                        <i class="fas fa-columns"></i>
                        Канбан
                    </a>
                </div>
                <button class="btn btn-primary" onclick="openAddProjectModal()">
                    <i class="fas fa-plus"></i>
                    Новый проект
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
                    <label class="filter-label">Поиск</label>
                    <input type="text" class="filter-input" placeholder="Поиск проектов..." id="search-input">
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
                    <label class="filter-label">Приоритет</label>
                    <select class="filter-input" id="priority-filter">
                        <option value="">Все приоритеты</option>
                        <option value="high">Высокий</option>
                        <option value="medium">Средний</option>
                        <option value="low">Низкий</option>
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
                    </select>
                </div>
            </div>
        </div>

        <!-- Kanban Board -->
        <div class="kanban-board" id="kanban-board">
            <!-- Инициация -->
            <div class="kanban-column" data-stage="initiation">
                <div class="column-header">
                    <div class="column-title">
                        <i class="fas fa-lightbulb"></i>
                        Инициация
                    </div>
                    <div class="column-count" id="initiation-count">3</div>
                    <div class="column-actions">
                        <button class="column-action" onclick="addCard('initiation')">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="column-content" id="initiation-content">
                    <div class="project-card" draggable="true" data-id="1">
                        <div class="card-header">
                            <div class="card-title">Внедрение корпоративного интернета</div>
                            <div class="card-priority priority-high">Высокий</div>
                        </div>
                        <div class="card-description">
                            Настройка высокоскоростного интернета для офиса на 50 рабочих мест
                        </div>
                        <div class="card-tags">
                            <span class="card-tag">Интернет</span>
                            <span class="card-tag">Корпоративный</span>
                        </div>
                        <div class="card-meta">
                            <div class="card-client">ООО ТехноПром</div>
                            <div class="card-revenue">₽150,000</div>
                        </div>
                        <div class="card-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 25%"></div>
                            </div>
                            <div class="progress-text">25% завершено</div>
                        </div>
                        <div class="card-footer">
                            <div class="card-assignee">
                                <div class="assignee-avatar">ИИ</div>
                                <div class="assignee-name">Иванов И.И.</div>
                            </div>
                            <div class="card-actions">
                                <button class="card-action" onclick="editCard(1)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="card-action" onclick="deleteCard(1)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="project-card" draggable="true" data-id="2">
                        <div class="card-header">
                            <div class="card-title">Настройка IP-телефонии</div>
                            <div class="card-priority priority-medium">Средний</div>
                        </div>
                        <div class="card-description">
                            Внедрение современной IP-телефонии с интеграцией в CRM
                        </div>
                        <div class="card-tags">
                            <span class="card-tag">Телефония</span>
                            <span class="card-tag">IP</span>
                        </div>
                        <div class="card-meta">
                            <div class="card-client">АО СтройМаш</div>
                            <div class="card-revenue">₽80,000</div>
                        </div>
                        <div class="card-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 10%"></div>
                            </div>
                            <div class="progress-text">10% завершено</div>
                        </div>
                        <div class="card-footer">
                            <div class="card-assignee">
                                <div class="assignee-avatar">ПП</div>
                                <div class="assignee-name">Петров П.П.</div>
                            </div>
                            <div class="card-actions">
                                <button class="card-action" onclick="editCard(2)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="card-action" onclick="deleteCard(2)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button class="add-card-btn" onclick="addCard('initiation')">
                        <i class="fas fa-plus"></i>
                        Добавить проект
                    </button>
                </div>
            </div>

            <!-- Планирование -->
            <div class="kanban-column" data-stage="planning">
                <div class="column-header">
                    <div class="column-title">
                        <i class="fas fa-tasks"></i>
                        Планирование
                    </div>
                    <div class="column-count" id="planning-count">2</div>
                    <div class="column-actions">
                        <button class="column-action" onclick="addCard('planning')">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="column-content" id="planning-content">
                    <div class="project-card" draggable="true" data-id="3">
                        <div class="card-header">
                            <div class="card-title">Миграция в облако</div>
                            <div class="card-priority priority-high">Высокий</div>
                        </div>
                        <div class="card-description">
                            Перенос корпоративных сервисов в облачную инфраструктуру
                        </div>
                        <div class="card-tags">
                            <span class="card-tag">Облако</span>
                            <span class="card-tag">Миграция</span>
                        </div>
                        <div class="card-meta">
                            <div class="card-client">ЗАО ФинансГрупп</div>
                            <div class="card-revenue">₽300,000</div>
                        </div>
                        <div class="card-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 40%"></div>
                            </div>
                            <div class="progress-text">40% завершено</div>
                        </div>
                        <div class="card-footer">
                            <div class="card-assignee">
                                <div class="assignee-avatar">СС</div>
                                <div class="assignee-name">Сидоров С.С.</div>
                            </div>
                            <div class="card-actions">
                                <button class="card-action" onclick="editCard(3)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="card-action" onclick="deleteCard(3)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button class="add-card-btn" onclick="addCard('planning')">
                        <i class="fas fa-plus"></i>
                        Добавить проект
                    </button>
                </div>
            </div>

            <!-- Выполнение -->
            <div class="kanban-column" data-stage="execution">
                <div class="column-header">
                    <div class="column-title">
                        <i class="fas fa-cogs"></i>
                        Выполнение
                    </div>
                    <div class="column-count" id="execution-count">4</div>
                    <div class="column-actions">
                        <button class="column-action" onclick="addCard('execution')">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="column-content" id="execution-content">
                    <div class="project-card" draggable="true" data-id="4">
                        <div class="card-header">
                            <div class="card-title">Внедрение системы безопасности</div>
                            <div class="card-priority priority-high">Высокий</div>
                        </div>
                        <div class="card-description">
                            Комплексная система кибербезопасности с мониторингом
                        </div>
                        <div class="card-tags">
                            <span class="card-tag">Безопасность</span>
                            <span class="card-tag">Мониторинг</span>
                        </div>
                        <div class="card-meta">
                            <div class="card-client">ООО МедиаГрупп</div>
                            <div class="card-revenue">₽200,000</div>
                        </div>
                        <div class="card-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 65%"></div>
                            </div>
                            <div class="progress-text">65% завершено</div>
                        </div>
                        <div class="card-footer">
                            <div class="card-assignee">
                                <div class="assignee-avatar">КК</div>
                                <div class="assignee-name">Козлов К.К.</div>
                            </div>
                            <div class="card-actions">
                                <button class="card-action" onclick="editCard(4)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="card-action" onclick="deleteCard(4)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="project-card" draggable="true" data-id="5">
                        <div class="card-header">
                            <div class="card-title">IT-консалтинг</div>
                            <div class="card-priority priority-low">Низкий</div>
                        </div>
                        <div class="card-description">
                            Консультации по оптимизации IT-инфраструктуры
                        </div>
                        <div class="card-tags">
                            <span class="card-tag">Консалтинг</span>
                            <span class="card-tag">IT</span>
                        </div>
                        <div class="card-meta">
                            <div class="card-client">ИП Смирнов</div>
                            <div class="card-revenue">₽50,000</div>
                        </div>
                        <div class="card-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 80%"></div>
                            </div>
                            <div class="progress-text">80% завершено</div>
                        </div>
                        <div class="card-footer">
                            <div class="card-assignee">
                                <div class="assignee-avatar">ВВ</div>
                                <div class="assignee-name">Волкова В.В.</div>
                            </div>
                            <div class="card-actions">
                                <button class="card-action" onclick="editCard(5)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="card-action" onclick="deleteCard(5)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button class="add-card-btn" onclick="addCard('execution')">
                        <i class="fas fa-plus"></i>
                        Добавить проект
                    </button>
                </div>
            </div>

            <!-- Контроль -->
            <div class="kanban-column" data-stage="control">
                <div class="column-header">
                    <div class="column-title">
                        <i class="fas fa-clipboard-check"></i>
                        Контроль
                    </div>
                    <div class="column-count" id="control-count">1</div>
                    <div class="column-actions">
                        <button class="column-action" onclick="addCard('control')">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="column-content" id="control-content">
                    <div class="project-card" draggable="true" data-id="6">
                        <div class="card-header">
                            <div class="card-title">Тестирование системы</div>
                            <div class="card-priority priority-medium">Средний</div>
                        </div>
                        <div class="card-description">
                            Комплексное тестирование внедренной системы
                        </div>
                        <div class="card-tags">
                            <span class="card-tag">Тестирование</span>
                            <span class="card-tag">QA</span>
                        </div>
                        <div class="card-meta">
                            <div class="card-client">ООО ТестКом</div>
                            <div class="card-revenue">₽75,000</div>
                        </div>
                        <div class="card-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 90%"></div>
                            </div>
                            <div class="progress-text">90% завершено</div>
                        </div>
                        <div class="card-footer">
                            <div class="card-assignee">
                                <div class="assignee-avatar">ИИ</div>
                                <div class="assignee-name">Иванов И.И.</div>
                            </div>
                            <div class="card-actions">
                                <button class="card-action" onclick="editCard(6)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="card-action" onclick="deleteCard(6)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button class="add-card-btn" onclick="addCard('control')">
                        <i class="fas fa-plus"></i>
                        Добавить проект
                    </button>
                </div>
            </div>

            <!-- Завершение -->
            <div class="kanban-column" data-stage="completion">
                <div class="column-header">
                    <div class="column-title">
                        <i class="fas fa-check-circle"></i>
                        Завершение
                    </div>
                    <div class="column-count" id="completion-count">2</div>
                    <div class="column-actions">
                        <button class="column-action" onclick="addCard('completion')">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="column-content" id="completion-content">
                    <div class="project-card" draggable="true" data-id="7">
                        <div class="card-header">
                            <div class="card-title">Сдача проекта</div>
                            <div class="card-priority priority-low">Низкий</div>
                        </div>
                        <div class="card-description">
                            Финальная сдача и передача проекта заказчику
                        </div>
                        <div class="card-tags">
                            <span class="card-tag">Сдача</span>
                            <span class="card-tag">Завершение</span>
                        </div>
                        <div class="card-meta">
                            <div class="card-client">ООО ФиналПроект</div>
                            <div class="card-revenue">₽120,000</div>
                        </div>
                        <div class="card-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 100%"></div>
                            </div>
                            <div class="progress-text">100% завершено</div>
                        </div>
                        <div class="card-footer">
                            <div class="card-assignee">
                                <div class="assignee-avatar">ПП</div>
                                <div class="assignee-name">Петров П.П.</div>
                            </div>
                            <div class="card-actions">
                                <button class="card-action" onclick="editCard(7)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="card-action" onclick="deleteCard(7)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button class="add-card-btn" onclick="addCard('completion')">
                        <i class="fas fa-plus"></i>
                        Добавить проект
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Project Modal -->
    <div class="modal" id="project-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modal-title">Новый проект</h3>
                <button class="modal-close" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="project-form">
                <div class="form-group">
                    <label class="form-label">Название проекта</label>
                    <input type="text" class="form-input" id="project-name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Описание</label>
                    <textarea class="form-input form-textarea" id="project-description"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Клиент</label>
                    <input type="text" class="form-input" id="project-client" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Менеджер</label>
                    <select class="form-select" id="project-manager" required>
                        <option value="">Выберите менеджера</option>
                        <option value="1">Иванов И.И.</option>
                        <option value="2">Петров П.П.</option>
                        <option value="3">Сидоров С.С.</option>
                        <option value="4">Козлов К.К.</option>
                        <option value="5">Волкова В.В.</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Приоритет</label>
                    <select class="form-select" id="project-priority" required>
                        <option value="low">Низкий</option>
                        <option value="medium" selected>Средний</option>
                        <option value="high">Высокий</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Выручка (₽)</label>
                    <input type="number" class="form-input" id="project-revenue" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Прогресс (%)</label>
                    <input type="range" class="form-input" id="project-progress" min="0" max="100" value="0">
                    <div id="progress-value">0%</div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Отмена</button>
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let draggedElement = null;
        let currentEditingId = null;

        // Initialize drag and drop
        function initializeDragAndDrop() {
            const cards = document.querySelectorAll('.project-card');
            const columns = document.querySelectorAll('.kanban-column');

            cards.forEach(card => {
                card.addEventListener('dragstart', handleDragStart);
                card.addEventListener('dragend', handleDragEnd);
            });

            columns.forEach(column => {
                column.addEventListener('dragover', handleDragOver);
                column.addEventListener('drop', handleDrop);
                column.addEventListener('dragenter', handleDragEnter);
                column.addEventListener('dragleave', handleDragLeave);
            });
        }

        function handleDragStart(e) {
            draggedElement = this;
            this.classList.add('dragging');
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/html', this.outerHTML);
        }

        function handleDragEnd(e) {
            this.classList.remove('dragging');
            draggedElement = null;
        }

        function handleDragOver(e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
        }

        function handleDragEnter(e) {
            e.preventDefault();
            this.classList.add('drag-over');
        }

        function handleDragLeave(e) {
            this.classList.remove('drag-over');
        }

        function handleDrop(e) {
            e.preventDefault();
            this.classList.remove('drag-over');
            
            if (draggedElement) {
                const newStage = this.dataset.stage;
                const oldStage = draggedElement.closest('.kanban-column').dataset.stage;
                
                if (newStage !== oldStage) {
                    // Move card to new column
                    const newColumn = this.querySelector('.column-content');
                    newColumn.insertBefore(draggedElement, newColumn.querySelector('.add-card-btn'));
                    
                    // Update counts
                    updateColumnCounts();
                    
                    // Show notification
                    showNotification(`Проект перемещен в этап "${getStageName(newStage)}"`, 'success');
                }
            }
        }

        function getStageName(stage) {
            const names = {
                'initiation': 'Инициация',
                'planning': 'Планирование',
                'execution': 'Выполнение',
                'control': 'Контроль',
                'completion': 'Завершение'
            };
            return names[stage] || stage;
        }

        function updateColumnCounts() {
            const columns = ['initiation', 'planning', 'execution', 'control', 'completion'];
            columns.forEach(column => {
                const count = document.querySelector(`#${column}-content`).children.length - 1; // -1 for add button
                document.getElementById(`${column}-count`).textContent = count;
            });
        }

        // Modal functions
        function openAddProjectModal() {
            currentEditingId = null;
            document.getElementById('modal-title').textContent = 'Новый проект';
            document.getElementById('project-form').reset();
            document.getElementById('progress-value').textContent = '0%';
            document.getElementById('project-modal').classList.add('active');
        }

        function editCard(id) {
            currentEditingId = id;
            document.getElementById('modal-title').textContent = 'Редактировать проект';
            // Fill form with existing data
            document.getElementById('project-modal').classList.add('active');
        }

        function deleteCard(id) {
            if (confirm('Вы уверены, что хотите удалить этот проект?')) {
                const card = document.querySelector(`[data-id="${id}"]`);
                card.remove();
                updateColumnCounts();
                showNotification('Проект удален', 'success');
            }
        }

        function closeModal() {
            document.getElementById('project-modal').classList.remove('active');
        }

        function addCard(stage) {
            openAddProjectModal();
            // Set default stage
            document.getElementById('project-stage').value = stage;
        }

        // Form handling
        document.getElementById('project-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = {
                name: document.getElementById('project-name').value,
                description: document.getElementById('project-description').value,
                client: document.getElementById('project-client').value,
                manager: document.getElementById('project-manager').value,
                priority: document.getElementById('project-priority').value,
                revenue: document.getElementById('project-revenue').value,
                progress: document.getElementById('project-progress').value
            };

            if (currentEditingId) {
                // Update existing card
                showNotification('Проект обновлен', 'success');
            } else {
                // Create new card
                createNewCard(formData);
                showNotification('Проект создан', 'success');
            }
            
            closeModal();
        });

        function createNewCard(data) {
            const stage = document.getElementById('project-stage')?.value || 'initiation';
            const column = document.getElementById(`${stage}-content`);
            const addButton = column.querySelector('.add-card-btn');
            
            const newCard = document.createElement('div');
            newCard.className = 'project-card';
            newCard.draggable = true;
            newCard.dataset.id = Date.now();
            
            const managerName = document.querySelector(`#project-manager option[value="${data.manager}"]`).textContent;
            const initials = managerName.split(' ').map(n => n[0]).join('');
            
            newCard.innerHTML = `
                <div class="card-header">
                    <div class="card-title">${data.name}</div>
                    <div class="card-priority priority-${data.priority}">${getPriorityName(data.priority)}</div>
                </div>
                <div class="card-description">${data.description}</div>
                <div class="card-tags">
                    <span class="card-tag">Новый</span>
                </div>
                <div class="card-meta">
                    <div class="card-client">${data.client}</div>
                    <div class="card-revenue">₽${parseInt(data.revenue).toLocaleString('ru-RU')}</div>
                </div>
                <div class="card-progress">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: ${data.progress}%"></div>
                    </div>
                    <div class="progress-text">${data.progress}% завершено</div>
                </div>
                <div class="card-footer">
                    <div class="card-assignee">
                        <div class="assignee-avatar">${initials}</div>
                        <div class="assignee-name">${managerName}</div>
                    </div>
                    <div class="card-actions">
                        <button class="card-action" onclick="editCard(${newCard.dataset.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="card-action" onclick="deleteCard(${newCard.dataset.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            
            column.insertBefore(newCard, addButton);
            
            // Add drag event listeners
            newCard.addEventListener('dragstart', handleDragStart);
            newCard.addEventListener('dragend', handleDragEnd);
            
            updateColumnCounts();
        }

        function getPriorityName(priority) {
            const names = {
                'high': 'Высокий',
                'medium': 'Средний',
                'low': 'Низкий'
            };
            return names[priority] || priority;
        }

        // Progress slider
        document.getElementById('project-progress').addEventListener('input', function() {
            document.getElementById('progress-value').textContent = this.value + '%';
        });

        // Filter functions
        function applyFilters() {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            const managerFilter = document.getElementById('manager-filter').value;
            const priorityFilter = document.getElementById('priority-filter').value;
            const serviceFilter = document.getElementById('service-filter').value;

            const cards = document.querySelectorAll('.project-card');
            
            cards.forEach(card => {
                let show = true;
                
                // Search filter
                if (searchTerm) {
                    const title = card.querySelector('.card-title').textContent.toLowerCase();
                    const description = card.querySelector('.card-description').textContent.toLowerCase();
                    if (!title.includes(searchTerm) && !description.includes(searchTerm)) {
                        show = false;
                    }
                }
                
                // Priority filter
                if (priorityFilter) {
                    const priority = card.querySelector('.card-priority').classList.contains(`priority-${priorityFilter}`);
                    if (!priority) {
                        show = false;
                    }
                }
                
                card.style.display = show ? 'block' : 'none';
            });
        }

        // Event listeners for filters
        document.getElementById('search-input').addEventListener('input', applyFilters);
        document.getElementById('manager-filter').addEventListener('change', applyFilters);
        document.getElementById('priority-filter').addEventListener('change', applyFilters);
        document.getElementById('service-filter').addEventListener('change', applyFilters);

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
        document.getElementById('project-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', () => {
            initializeDragAndDrop();
            updateColumnCounts();
        });
    </script>
</body>
</html>
