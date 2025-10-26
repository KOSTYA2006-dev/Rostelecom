<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ростелеком Бизнес - Реестр изменений</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/admin/admin-main.css">
    <link rel="stylesheet" href="./assets/css/header/header.css">
    <link rel="stylesheet" href="./assets/css/user.css">
    <style>
        .changes-registry {
            background: #f8fafc;
            min-height: 100vh;
        }

        .registry-container {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(0, 51, 102, 0.1);
            margin-top: 20px;
        }

        .filters-section {
            background: #f8fafc;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 24px;
        }

        .filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--rostelcom-blue);
            box-shadow: 0 0 0 3px rgba(0, 57, 166, 0.1);
        }

        .btn-filter {
            background: var(--rostelcom-blue);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-filter:hover {
            background: #1e40af;
        }

        .changes-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .changes-table th,
        .changes-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .changes-table th {
            background: #f8fafc;
            font-weight: 600;
            color: var(--rostelcom-blue);
        }

        .changes-table tr:hover {
            background: #f8fafc;
        }

        .change-type {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .change-type.stage-change {
            background: #dbeafe;
            color: #1e40af;
        }

        .change-type.revenue-change {
            background: #dcfce7;
            color: #166534;
        }

        .change-type.project-created {
            background: #fef3c7;
            color: #92400e;
        }

        .change-type.project-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .change-details {
            font-size: 14px;
            color: #374151;
        }

        .change-time {
            font-size: 12px;
            color: #9ca3af;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 24px;
        }

        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            text-decoration: none;
            color: #374151;
            font-size: 14px;
        }

        .pagination a:hover {
            background: #f8fafc;
        }

        .pagination .current {
            background: var(--rostelcom-blue);
            color: white;
            border-color: var(--rostelcom-blue);
        }
    </style>
</head>
<body>
@include('header.header')

<div class="user-container changes-registry">
    <div class="nav-buttons">
        <a href="{{ route('analyst.dashboard') }}" class="nav-button">
            <span class="button-text">📊 Дашбоард</span>
        </a>
        <a href="{{ route('analyst.reports') }}" class="nav-button">
            <span class="button-text">📋 Отчеты</span>
        </a>
        <a href="{{ route('analyst.changes') }}" class="nav-button active">
            <span class="button-text">📝 Изменения</span>
        </a>
        <a href="{{ route('main') }}" class="nav-button">
            <span class="button-text">🏠 Главная</span>
        </a>
    </div>

    <div class="registry-container">
        <h2 style="color: var(--rostelcom-blue); margin-bottom: 24px; text-align: center;">Реестр изменений</h2>

        <!-- Фильтры -->
        <div class="filters-section">
            <form method="GET" action="{{ route('analyst.changes') }}">
                <div class="filters-grid">
                    <div>
                        <label style="display: block; margin-bottom: 4px; font-weight: 500;">Дата от:</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 4px; font-weight: 500;">Дата до:</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 4px; font-weight: 500;">Тип изменения:</label>
                        <select name="change_type" class="form-control">
                            <option value="">Все типы</option>
                            <option value="stage_change" {{ request('change_type') === 'stage_change' ? 'selected' : '' }}>Изменение этапа</option>
                            <option value="revenue_change" {{ request('change_type') === 'revenue_change' ? 'selected' : '' }}>Изменение выручки</option>
                            <option value="project_created" {{ request('change_type') === 'project_created' ? 'selected' : '' }}>Создание проекта</option>
                            <option value="project_cancelled" {{ request('change_type') === 'project_cancelled' ? 'selected' : '' }}>Отмена проекта</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 4px; font-weight: 500;">Пользователь:</label>
                        <select name="user_id" class="form-control">
                            <option value="">Все пользователи</option>
                            @foreach(\App\Models\User::all() as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->fio }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn-filter">Применить фильтры</button>
            </form>
        </div>

        <!-- Таблица изменений -->
        <table class="changes-table">
            <thead>
                <tr>
                    <th>Дата</th>
                    <th>Тип</th>
                    <th>Пользователь</th>
                    <th>Проект</th>
                    <th>Изменение</th>
                </tr>
            </thead>
            <tbody>
                @forelse($changes as $change)
                <tr>
                    <td>
                        <div class="change-time">{{ $change->created_at->format('d.m.Y H:i') }}</div>
                    </td>
                    <td>
                        <span class="change-type {{ $change->change_type }}">
                            @switch($change->change_type)
                                @case('stage_change') Изменение этапа @break
                                @case('revenue_change') Изменение выручки @break
                                @case('project_created') Создание проекта @break
                                @case('project_cancelled') Отмена проекта @break
                                @default {{ $change->change_type }}
                            @endswitch
                        </span>
                    </td>
                    <td>
                        <div class="change-details">{{ $change->user->fio }}</div>
                    </td>
                    <td>
                        <div class="change-details">{{ $change->project->name }}</div>
                    </td>
                    <td>
                        <div class="change-details">
                            @if($change->change_type === 'stage_change')
                                Этап изменен с "{{ $change->old_value }}" на "{{ $change->new_value }}"
                            @elseif($change->change_type === 'revenue_change')
                                Выручка изменена с {{ number_format($change->old_value, 0, ',', ' ') }} ₽ на {{ number_format($change->new_value, 0, ',', ' ') }} ₽
                            @elseif($change->change_type === 'project_created')
                                Проект создан
                            @elseif($change->change_type === 'project_cancelled')
                                Проект отменен
                            @else
                                {{ $change->field_name }}: {{ $change->old_value }} → {{ $change->new_value }}
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 40px; color: #64748b;">
                        Нет изменений по выбранным критериям
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Пагинация -->
        @if($changes->hasPages())
        <div class="pagination">
            @if($changes->onFirstPage())
                <span>&laquo;</span>
            @else
                <a href="{{ $changes->previousPageUrl() }}">&laquo;</a>
            @endif

            @foreach($changes->getUrlRange(1, $changes->lastPage()) as $page => $url)
                @if($page == $changes->currentPage())
                    <span class="current">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if($changes->hasMorePages())
                <a href="{{ $changes->nextPageUrl() }}">&raquo;</a>
            @else
                <span>&raquo;</span>
            @endif
        </div>
        @endif
    </div>
</div>

<script src="js/main.js"></script>
</body>
</html>
