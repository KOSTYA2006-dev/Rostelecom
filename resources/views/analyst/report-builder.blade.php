<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ростелеком Бизнес - Конструктор отчетов</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/admin/admin-main.css">
    <link rel="stylesheet" href="./assets/css/header/header.css">
    <link rel="stylesheet" href="./assets/css/user.css">
    <style>
        .report-builder {
            background: #f8fafc;
            min-height: 100vh;
        }

        .builder-container {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
            margin-top: 20px;
        }

        .filters-panel {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(0, 51, 102, 0.1);
            height: fit-content;
        }

        .results-panel {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(0, 51, 102, 0.1);
        }

        .filter-group {
            margin-bottom: 24px;
        }

        .filter-group h4 {
            color: var(--rostelcom-blue);
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 12px;
            border-bottom: 2px solid var(--rostelcom-red);
            padding-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
            margin-bottom: 8px;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--rostelcom-blue);
            box-shadow: 0 0 0 3px rgba(0, 57, 166, 0.1);
        }

        .checkbox-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-height: 200px;
            overflow-y: auto;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox-item input[type="checkbox"] {
            width: 16px;
            height: 16px;
        }

        .checkbox-item label {
            font-size: 14px;
            color: #374151;
            cursor: pointer;
        }

        .btn-generate {
            width: 100%;
            background: linear-gradient(135deg, var(--rostelcom-blue) 0%, #1e40af 100%);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease;
            margin-bottom: 16px;
        }

        .btn-generate:hover {
            transform: translateY(-2px);
        }

        .btn-export {
            width: 100%;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease;
            margin-bottom: 8px;
        }

        .btn-export:hover {
            transform: translateY(-2px);
        }

        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 2px solid #e2e8f0;
        }

        .results-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--rostelcom-blue);
        }

        .results-count {
            background: var(--rostelcom-red);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .results-table th,
        .results-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .results-table th {
            background: #f8fafc;
            font-weight: 600;
            color: var(--rostelcom-blue);
        }

        .results-table tr:hover {
            background: #f8fafc;
        }

        .loading {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }

        .export-buttons {
            display: flex;
            gap: 8px;
            margin-top: 16px;
        }

        .export-buttons .btn-export {
            flex: 1;
            margin-bottom: 0;
        }
    </style>
</head>
<body>
@include('header.header')

<div class="user-container report-builder">
    <div class="nav-buttons">
        <a href="{{ route('analyst.dashboard') }}" class="nav-button">
            <span class="button-text">📊 Дашбоард</span>
        </a>
        <a href="{{ route('analyst.reports') }}" class="nav-button active">
            <span class="button-text">📋 Отчеты</span>
        </a>
        <a href="{{ route('analyst.changes') }}" class="nav-button">
            <span class="button-text">📝 Изменения</span>
        </a>
        <a href="{{ route('main') }}" class="nav-button">
            <span class="button-text">🏠 Главная</span>
        </a>
    </div>

    <div class="builder-container">
        <!-- Панель фильтров -->
        <div class="filters-panel">
            <h3 style="color: var(--rostelcom-blue); margin-bottom: 24px; text-align: center;">Конструктор отчетов</h3>

            <form id="report-form">
                <!-- Период -->
                <div class="filter-group">
                    <h4>Период</h4>
                    <input type="date" name="date_from" class="form-control" placeholder="Дата начала">
                    <input type="date" name="date_to" class="form-control" placeholder="Дата окончания">
                </div>

                <!-- Менеджеры -->
                <div class="filter-group">
                    <h4>Менеджеры</h4>
                    <div class="checkbox-group">
                        @foreach($managers as $manager)
                        <div class="checkbox-item">
                            <input type="checkbox" name="managers[]" value="{{ $manager->id }}" id="manager_{{ $manager->id }}">
                            <label for="manager_{{ $manager->id }}">{{ $manager->fio }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Услуги -->
                <div class="filter-group">
                    <h4>Услуги</h4>
                    <div class="checkbox-group">
                        @foreach($services as $service)
                        <div class="checkbox-item">
                            <input type="checkbox" name="services[]" value="{{ $service->id }}" id="service_{{ $service->id }}">
                            <label for="service_{{ $service->id }}">{{ $service->name }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Этапы -->
                <div class="filter-group">
                    <h4>Этапы проекта</h4>
                    <div class="checkbox-group">
                        @foreach($stages as $stage)
                        <div class="checkbox-item">
                            <input type="checkbox" name="stages[]" value="{{ $stage->id }}" id="stage_{{ $stage->id }}">
                            <label for="stage_{{ $stage->id }}">{{ $stage->name }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Финансовые показатели -->
                <div class="filter-group">
                    <h4>Выручка</h4>
                    <input type="number" name="revenue_min" class="form-control" placeholder="От (руб.)">
                    <input type="number" name="revenue_max" class="form-control" placeholder="До (руб.)">
                </div>

                <!-- Группировка -->
                <div class="filter-group">
                    <h4>Группировка</h4>
                    <select name="group_by" class="form-control">
                        <option value="">Без группировки</option>
                        <option value="manager_id">По менеджерам</option>
                        <option value="service_id">По услугам</option>
                        <option value="stage_id">По этапам</option>
                    </select>
                </div>

                <!-- Сортировка -->
                <div class="filter-group">
                    <h4>Сортировка</h4>
                    <select name="sort_by" class="form-control">
                        <option value="name">По названию</option>
                        <option value="start_date">По дате начала</option>
                        <option value="revenue_plan">По плановой выручке</option>
                        <option value="revenue_fact">По фактической выручке</option>
                    </select>
                    <select name="sort_direction" class="form-control">
                        <option value="asc">По возрастанию</option>
                        <option value="desc">По убыванию</option>
                    </select>
                </div>

                <button type="submit" class="btn-generate">Сгенерировать отчет</button>
            </form>
        </div>

        <!-- Панель результатов -->
        <div class="results-panel">
            <div class="results-header">
                <h3 class="results-title">Результаты отчета</h3>
                <span class="results-count" id="results-count">0 записей</span>
            </div>

            <div id="results-content">
                <div class="no-data">
                    <p>Выберите параметры и нажмите "Сгенерировать отчет"</p>
                </div>
            </div>

            <div class="export-buttons" id="export-buttons" style="display: none;">
                <button class="btn-export" onclick="exportReport('xlsx')">📊 Excel</button>
                <button class="btn-export" onclick="exportReport('pdf')">📄 PDF</button>
                <button class="btn-export" onclick="exportReport('csv')">📋 CSV</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('report-form');
    const resultsContent = document.getElementById('results-content');
    const resultsCount = document.getElementById('results-count');
    const exportButtons = document.getElementById('export-buttons');

    let currentData = [];

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(form);

        // Показываем загрузку
        resultsContent.innerHTML = '<div class="loading">Генерация отчета...</div>';
        exportButtons.style.display = 'none';

        fetch('{{ route("analyst.reports.generate") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                currentData = data.data;
                displayResults(data.data);
                resultsCount.textContent = `${data.total} записей`;
                exportButtons.style.display = 'flex';
            } else {
                resultsContent.innerHTML = '<div class="no-data">Ошибка при генерации отчета</div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            resultsContent.innerHTML = '<div class="no-data">Ошибка при генерации отчета</div>';
        });
    });

    function displayResults(data) {
        if (!data || (Array.isArray(data) && data.length === 0)) {
            resultsContent.innerHTML = '<div class="no-data">Нет данных по выбранным критериям</div>';
            return;
        }

        let html = '<table class="results-table">';

        if (Array.isArray(data)) {
            // Обычный список проектов
            html += '<thead><tr>';
            html += '<th>Название</th>';
            html += '<th>Клиент</th>';
            html += '<th>Менеджер</th>';
            html += '<th>Услуга</th>';
            html += '<th>Этап</th>';
            html += '<th>Выручка план</th>';
            html += '<th>Выручка факт</th>';
            html += '<th>Дата начала</th>';
            html += '</tr></thead><tbody>';

            data.forEach(project => {
                html += '<tr>';
                html += `<td>${project.name || ''}</td>`;
                html += `<td>${project.client_name || ''}</td>`;
                html += `<td>${project.manager?.fio || ''}</td>`;
                html += `<td>${project.service?.name || ''}</td>`;
                html += `<td>${project.stage?.name || ''}</td>`;
                html += `<td>${new Intl.NumberFormat('ru-RU').format(project.revenue_plan || 0)} ₽</td>`;
                html += `<td>${new Intl.NumberFormat('ru-RU').format(project.revenue_fact || 0)} ₽</td>`;
                html += `<td>${project.start_date || ''}</td>`;
                html += '</tr>';
            });
        } else {
            // Группированные данные
            html += '<thead><tr><th>Группа</th><th>Количество</th><th>Сумма выручки</th></tr></thead><tbody>';

            Object.entries(data).forEach(([group, projects]) => {
                const count = Array.isArray(projects) ? projects.length : 1;
                const totalRevenue = Array.isArray(projects)
                    ? projects.reduce((sum, p) => sum + (p.revenue_fact || 0), 0)
                    : (projects.revenue_fact || 0);

                html += '<tr>';
                html += `<td>${group}</td>`;
                html += `<td>${count}</td>`;
                html += `<td>${new Intl.NumberFormat('ru-RU').format(totalRevenue)} ₽</td>`;
                html += '</tr>';
            });
        }

        html += '</tbody></table>';
        resultsContent.innerHTML = html;
    }

    window.exportReport = function(format) {
        if (!currentData || currentData.length === 0) {
            alert('Нет данных для экспорта');
            return;
        }

        const formData = new FormData();
        formData.append('format', format);
        formData.append('data', JSON.stringify(currentData));

        fetch('{{ route("analyst.export") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(`Данные экспортированы в формате ${format.toUpperCase()}`);
            } else {
                alert('Ошибка при экспорте данных');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Ошибка при экспорте данных');
        });
    };
});
</script>

<script src="js/main.js"></script>
</body>
</html>
