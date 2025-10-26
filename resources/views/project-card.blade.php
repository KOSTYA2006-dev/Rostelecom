<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ростелеком Бизнес - Карточка проекта</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/admin/admin-main.css">
    <link rel="stylesheet" href="./assets/css/header/header.css">
    <link rel="stylesheet" href="assets/css/user.css">
    <style>
        :root {
            --purple-primary: #8b5cf6;
            --purple-light: #a78bfa;
            --purple-dark: #7c3aed;
            --orange-primary: #f97316;
            --orange-light: #fb923c;
            --orange-dark: #ea580c;
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--purple-primary) 0%, var(--orange-primary) 100%);
            min-height: 100vh;
            color: var(--gray-800);
        }

        .project-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .project-header {
            background: var(--white);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 20px 40px rgba(139, 92, 246, 0.15);
            border: 1px solid rgba(139, 92, 246, 0.1);
        }

        .project-title {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--purple-primary), var(--orange-primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
            text-align: center;
        }

        .project-subtitle {
            text-align: center;
            color: var(--gray-600);
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .project-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .project-card {
            background: var(--white);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(139, 92, 246, 0.1);
            border: 1px solid rgba(139, 92, 246, 0.1);
            transition: all 0.3s ease;
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(139, 92, 246, 0.2);
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--purple-primary);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title::before {
            content: '';
            width: 4px;
            height: 24px;
            background: linear-gradient(135deg, var(--purple-primary), var(--orange-primary));
            border-radius: 2px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--white);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--purple-primary);
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
        }

        .form-control::placeholder {
            color: var(--gray-400);
        }

        .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/stroke%3e%3c/svg%3e");
            background-position: right 12px center;
            background-repeat: no-repeat;
            background-size: 16px;
            padding-right: 40px;
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }

        .financial-section {
            background: var(--white);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(139, 92, 246, 0.1);
            border: 1px solid rgba(139, 92, 246, 0.1);
        }

        .financial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .financial-card {
            background: linear-gradient(135deg, var(--purple-light), var(--orange-light));
            border-radius: 12px;
            padding: 20px;
            color: var(--white);
            text-align: center;
        }

        .financial-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .financial-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .period-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            justify-content: center;
        }

        .period-btn {
            padding: 10px 20px;
            border: 2px solid var(--purple-primary);
            background: var(--white);
            color: var(--purple-primary);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .period-btn.active,
        .period-btn:hover {
            background: var(--purple-primary);
            color: var(--white);
        }

        .history-section {
            background: var(--white);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(139, 92, 246, 0.1);
            border: 1px solid rgba(139, 92, 246, 0.1);
        }

        .history-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid var(--gray-100);
        }

        .history-item:last-child {
            border-bottom: none;
        }

        .history-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 18px;
            color: var(--white);
        }

        .history-icon.stage {
            background: linear-gradient(135deg, var(--purple-primary), var(--purple-light));
        }

        .history-icon.revenue {
            background: linear-gradient(135deg, var(--orange-primary), var(--orange-light));
        }

        .history-icon.comment {
            background: linear-gradient(135deg, var(--gray-500), var(--gray-400));
        }

        .history-content {
            flex: 1;
        }

        .history-text {
            font-weight: 500;
            color: var(--gray-800);
            margin-bottom: 4px;
        }

        .history-time {
            font-size: 0.85rem;
            color: var(--gray-500);
        }

        .btn-save {
            background: linear-gradient(135deg, var(--purple-primary), var(--orange-primary));
            color: var(--white);
            border: none;
            padding: 15px 30px;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 20px;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(139, 92, 246, 0.3);
        }

        /* Additional Features */
        .project-timeline {
            background: var(--white);
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .project-timeline h3 {
            color: var(--gray-800);
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
            font-weight: 700;
        }

        .timeline-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid var(--gray-200);
        }

        .timeline-item:last-child {
            border-bottom: none;
        }

        .timeline-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }

        .timeline-content {
            flex: 1;
        }

        .timeline-title {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 0.25rem;
        }

        .timeline-description {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .timeline-date {
            color: var(--gray-500);
            font-size: 0.8rem;
        }

        .project-team {
            background: var(--white);
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .project-team h3 {
            color: var(--gray-800);
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
            font-weight: 700;
        }

        .team-member {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--gray-200);
        }

        .team-member:last-child {
            border-bottom: none;
        }

        .member-avatar {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .member-info {
            flex: 1;
        }

        .member-name {
            font-weight: 600;
            color: var(--gray-800);
        }

        .member-role {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .member-status {
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-online {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
        }

        .status-offline {
            background: rgba(107, 114, 128, 0.2);
            color: var(--gray-500);
        }

        .project-files {
            background: var(--white);
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .project-files h3 {
            color: var(--gray-800);
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
            font-weight: 700;
        }

        .file-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--gray-200);
        }

        .file-item:last-child {
            border-bottom: none;
        }

        .file-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .file-icon.pdf {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .file-icon.doc {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        }

        .file-icon.xls {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .file-icon.img {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .file-info {
            flex: 1;
        }

        .file-name {
            font-weight: 600;
            color: var(--gray-800);
        }

        .file-size {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .file-actions {
            display: flex;
            gap: 0.5rem;
        }

        .file-action {
            width: 2rem;
            height: 2rem;
            border-radius: 0.5rem;
            background: var(--gray-100);
            border: 1px solid var(--gray-300);
            color: var(--gray-600);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-action:hover {
            background: var(--purple-primary);
            color: white;
            border-color: var(--purple-primary);
        }

        .project-metrics {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .metric-card {
            background: var(--white);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .metric-value {
            font-size: 2rem;
            font-weight: 900;
            color: var(--gray-800);
            margin-bottom: 0.5rem;
        }

        .metric-label {
            color: var(--gray-600);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-size: 0.8rem;
        }

        .metric-change {
            font-size: 0.9rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }

        .metric-change.positive {
            color: #10b981;
        }

        .metric-change.negative {
            color: #ef4444;
        }

        .project-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }

        .action-btn {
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

        .action-btn.primary {
            background: var(--gradient-primary);
            color: white;
        }

        .action-btn.secondary {
            background: var(--gray-100);
            color: var(--gray-800);
            border: 1px solid var(--gray-300);
        }

        .action-btn.success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .action-btn.warning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-active {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: #d97706;
        }

        .status-completed {
            background: rgba(139, 92, 246, 0.1);
            color: var(--purple-primary);
        }

        @media (max-width: 768px) {
            .project-grid {
                grid-template-columns: 1fr;
            }
            
            .financial-grid {
                grid-template-columns: 1fr;
            }
            
            .project-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
@include('components.header')

<div class="project-container">
    <div class="project-header">
        <h1 class="project-title">Карточка проекта</h1>
        <p class="project-subtitle">Управление проектом и отслеживание прогресса</p>
    </div>

    <div style="display: grid; grid-template-columns: 300px 1fr; gap: 30px; margin-bottom: 30px;">
        <div style="background: white; border-radius: 16px; padding: 20px; box-shadow: 0 10px 30px rgba(139, 92, 246, 0.1); border: 1px solid rgba(139, 92, 246, 0.1); max-height: 600px; overflow-y: auto;">
            <h3 style="margin-bottom: 15px; font-weight: 700; color: var(--gray-800);">Список проектов</h3>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                @foreach($projects as $proj)
                <a href="{{ route('project.dashboard') }}?project_id={{ $proj->id }}" 
                   style="padding: 12px; background: {{ $proj->id == $project->id ? 'linear-gradient(135deg, var(--purple-primary), var(--orange-primary))' : 'var(--gray-50)' }}; 
                          color: {{ $proj->id == $project->id ? 'white' : 'var(--gray-800)' }}; 
                          border-radius: 10px; 
                          text-decoration: none; 
                          transition: all 0.3s ease;
                          border: 1px solid {{ $proj->id == $project->id ? 'transparent' : 'var(--gray-200)' }};">
                    <div style="font-weight: 600; margin-bottom: 4px;">{{ Str::limit($proj->name, 30) }}</div>
                    <div style="font-size: 0.85rem; opacity: 0.8;">
                        {{ $proj->manager->fio ?? 'Без менеджера' }}
                    </div>
                    <div style="font-size: 0.85rem; opacity: 0.8; margin-top: 4px;">
                        {{ $proj->stage->name ?? 'Без этапа' }}
                    </div>
                </a>
                @endforeach
            </div>
            
            <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--gray-200);">
                {{ $projects->links() }}
            </div>
        </div>
        
        <div>
            <form id="project-form">
        <div class="project-grid">
            <!-- Общая информация -->
            <div class="project-card">
                <h2 class="card-title">📋 Общая информация</h2>
                
                <div class="form-group">
                    <label class="form-label">Название проекта</label>
                    <input type="text" name="name" class="form-control" placeholder="Введите название проекта" value="{{ $project->name ?? '' }}">
                </div>

                <div class="form-group">
                    <label class="form-label">ИНН клиента</label>
                    <input type="text" name="client_inn" class="form-control" placeholder="1234567890" value="{{ $project->client_inn ?? '' }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Название клиента</label>
                    <input type="text" name="client_name" class="form-control" placeholder="ООО Название компании" value="{{ $project->client_name ?? '' }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Услуга</label>
                    <select name="service_id" class="form-control form-select">
                        <option value="">Выберите услугу</option>
                        @foreach($services as $service)
                        <option value="{{ $service->id }}" {{ ($project->service_id ?? '') == $service->id ? 'selected' : '' }}>
                            {{ $service->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Менеджер</label>
                    <select name="manager_id" class="form-control form-select">
                        <option value="">Выберите менеджера</option>
                        @foreach($managers as $manager)
                        <option value="{{ $manager->id }}" {{ ($project->manager_id ?? '') == $manager->id ? 'selected' : '' }}>
                            {{ $manager->fio }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Этап проекта</label>
                    <select name="stage_id" class="form-control form-select">
                        <option value="">Выберите этап</option>
                        @foreach($stages as $stage)
                        <option value="{{ $stage->id }}" {{ ($project->stage_id ?? '') == $stage->id ? 'selected' : '' }}>
                            {{ $stage->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Статус</label>
                    <div>
                        <span class="status-badge status-active">Активный</span>
                    </div>
                </div>
            </div>

            <!-- Дополнительная информация -->
            <div class="project-card">
                <h2 class="card-title">📝 Дополнительная информация</h2>
                
                <div class="form-group">
                    <label class="form-label">Дата начала</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $project->start_date ? $project->start_date->format('Y-m-d') : '' }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Планируемая дата завершения</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $project->end_date ? $project->end_date->format('Y-m-d') : '' }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Описание проекта</label>
                    <textarea name="description" class="form-control form-textarea" placeholder="Подробное описание проекта...">{{ $project->description ?? '' }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Комментарии</label>
                    <textarea name="comments" class="form-control form-textarea" placeholder="Дополнительные комментарии..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Планы на следующий период</label>
                    <textarea name="plans" class="form-control form-textarea" placeholder="Планы и задачи..."></textarea>
                </div>
            </div>
        </div>

        <!-- Финансовая информация -->
        <div class="financial-section">
            <h2 class="card-title">💰 Финансы</h2>
            
            <div class="period-selector">
                <button type="button" class="period-btn active" data-period="month">Месяц</button>
                <button type="button" class="period-btn" data-period="quarter">Квартал</button>
                <button type="button" class="period-btn" data-period="year">Год</button>
            </div>

            <div class="financial-grid">
                <div class="financial-card">
                    <div class="financial-value">{{ number_format($project->revenue_plan ?? 0, 0, ',', ' ') }} ₽</div>
                    <div class="financial-label">Плановая выручка</div>
                </div>
                <div class="financial-card">
                    <div class="financial-value">{{ number_format($project->revenue_fact ?? 0, 0, ',', ' ') }} ₽</div>
                    <div class="financial-label">Фактическая выручка</div>
                </div>
                <div class="financial-card">
                    <div class="financial-value">{{ number_format($project->costs ?? 0, 0, ',', ' ') }} ₽</div>
                    <div class="financial-label">Затраты</div>
                </div>
                <div class="financial-card">
                    <div class="financial-value">{{ number_format(($project->revenue_fact ?? 0) - ($project->costs ?? 0), 0, ',', ' ') }} ₽</div>
                    <div class="financial-label">Прибыль</div>
                </div>
            </div>

            @if(count($monthlyFinances) > 0)
            <div class="project-grid">
                <div class="form-group">
                    <label class="form-label">Выручка по периодам</label>
                    <div style="background: var(--gray-50); padding: 20px; border-radius: 12px; margin-top: 10px;">
                        @foreach($monthlyFinances as $finance)
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <span>{{ $finance['period'] }}</span>
                            <span style="font-weight: 600;">{{ number_format($finance['revenue'], 0, ',', ' ') }} ₽</span>
                        </div>
                        @endforeach
                        @if(count($monthlyFinances) == 0)
                        <div style="text-align: center; color: var(--gray-500); padding: 10px;">
                            Данных пока нет
                        </div>
                        @endif
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Затраты по периодам</label>
                    <div style="background: var(--gray-50); padding: 20px; border-radius: 12px; margin-top: 10px;">
                        @foreach($monthlyFinances as $finance)
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <span>{{ $finance['period'] }}</span>
                            <span style="font-weight: 600;">{{ number_format($finance['costs'], 0, ',', ' ') }} ₽</span>
                        </div>
                        @endforeach
                        @if(count($monthlyFinances) == 0)
                        <div style="text-align: center; color: var(--gray-500); padding: 10px;">
                            Данных пока нет
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- История изменений -->
        <div class="history-section">
            <h2 class="card-title">📚 История изменений</h2>
            
            @forelse($changes as $change)
            <div class="history-item">
                <div class="history-icon {{ $change->change_type === 'stage_change' ? 'stage' : ($change->change_type === 'revenue_change' ? 'revenue' : 'comment') }}">
                    @if($change->change_type === 'stage_change') 📊
                    @elseif($change->change_type === 'revenue_change') 💰
                    @elseif($change->change_type === 'project_created') ➕
                    @elseif($change->change_type === 'comment_added') 💬
                    @elseif($change->change_type === 'plans_updated') 📋
                    @else 🔄
                    @endif
                </div>
                <div class="history-content">
                    <div class="history-text">
                        @if($change->change_type === 'stage_change')
                            Этап изменен с "{{ $change->old_value }}" на "{{ $change->new_value }}"
                        @elseif($change->change_type === 'revenue_change')
                            Выручка изменена: {{ number_format($change->old_value, 0, ',', ' ') }} ₽ → {{ number_format($change->new_value, 0, ',', ' ') }} ₽
                        @elseif($change->change_type === 'project_created')
                            Проект создан, этап: "{{ $change->new_value }}"
                        @elseif($change->change_type === 'comment_added')
                            Добавлен комментарий: "{{ Str::limit($change->new_value, 50) }}"
                        @elseif($change->change_type === 'plans_updated')
                            Планы обновлены: "{{ Str::limit($change->new_value, 50) }}"
                        @else
                            {{ $change->field_name }}: {{ $change->old_value }} → {{ $change->new_value }}
                        @endif
                    </div>
                    <div class="history-time">{{ $change->created_at->format('d.m.Y, H:i') }} • {{ $change->user->fio ?? 'Система' }}</div>
                </div>
            </div>
            @empty
            <div class="history-item">
                <div class="history-content">
                    <div class="history-text" style="text-align: center; color: var(--gray-500); padding: 20px;">
                        История изменений пуста
                    </div>
                </div>
            </div>
            @endforelse
        </div>

        <button type="submit" class="btn-save">💾 Сохранить изменения</button>
            </form>
        </div>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function() {
    // Обработчики для переключения периода
    document.querySelectorAll('.period-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.period-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const period = this.dataset.period;
            updateFinancialData(period);
        });
    });
    
    // Обработчик формы
    document.getElementById('project-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        // Показываем загрузку
        const submitBtn = this.querySelector('.btn-save');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = '💾 Сохранение...';
        submitBtn.disabled = true;
        
        fetch('{{ route("project.update") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Проект успешно сохранен!', 'success');
                // Обновляем страницу через 2 секунды
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            } else {
                showNotification('Ошибка при сохранении проекта', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Ошибка при сохранении проекта', 'error');
        })
        .finally(() => {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        });
    });
    
    function updateFinancialData(period) {
        // Здесь будет обновление финансовых данных в зависимости от периода
        console.log('Обновление данных для периода:', period);
    }
    
    function showNotification(message, type) {
        // Создаем уведомление
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? 'linear-gradient(135deg, #10b981, #059669)' : 'linear-gradient(135deg, #ef4444, #dc2626)'};
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            z-index: 1000;
            font-weight: 600;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        `;
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        // Анимация появления
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);
        
        // Удаление через 3 секунды
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }

    function editProject() {
        showNotification('Редактирование проекта...', 'info');
        // Simulate project editing
        setTimeout(() => {
            showNotification('Проект обновлен!', 'success');
        }, 1500);
    }

    function duplicateProject() {
        if (confirm('Создать копию проекта?')) {
            showNotification('Создание копии проекта...', 'info');
            setTimeout(() => {
                showNotification('Копия проекта создана!', 'success');
            }, 2000);
        }
    }

    function completeProject() {
        if (confirm('Завершить проект? Это действие необратимо.')) {
            showNotification('Завершение проекта...', 'info');
            setTimeout(() => {
                showNotification('Проект успешно завершен!', 'success');
            }, 2000);
        }
    }

    function pauseProject() {
        if (confirm('Приостановить проект?')) {
            showNotification('Приостановка проекта...', 'info');
            setTimeout(() => {
                showNotification('Проект приостановлен!', 'success');
            }, 1500);
        }
    }

    function exportProject() {
        showNotification('Экспорт проекта...', 'info');
        setTimeout(() => {
            showNotification('Проект экспортирован!', 'success');
        }, 3000);
    }
});
</script>

<script src="js/main.js"></script>
</body>
</html>
