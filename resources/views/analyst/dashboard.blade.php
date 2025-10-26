<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ростелеком Бизнес - Аналитический дашбоард</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-purple: #8b5cf6;
            --primary-orange: #f97316;
            --primary-blue: #3b82f6;
            --primary-green: #10b981;
            --primary-red: #ef4444;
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
        
        .analyst-dashboard {
            background: var(--dark-bg);
            min-height: 100vh;
            padding: 6rem 2rem 2rem;
        }
        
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

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .kpi-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 24px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            transition: transform 0.3s ease;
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
            box-shadow: var(--shadow-xl);
        }

        .kpi-value {
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .kpi-label {
            color: var(--text-secondary);
            font-size: 0.875rem;
            font-weight: 500;
        }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 24px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
        }
        
        .chart-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-purple), var(--primary-orange));
        }

        .chart-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 20px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
            margin-top: 10px;
        }

        .recent-changes {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 24px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
        }

        .change-item {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .change-item:last-child {
            border-bottom: none;
        }

        .change-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 18px;
        }

        .change-content {
            flex: 1;
        }

        .change-text {
            font-size: 0.875rem;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .change-time {
            font-size: 0.75rem;
            color: var(--text-muted);
        }
        
        .page-header {
            margin-bottom: 2rem;
        }
        
        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .page-title i {
            color: var(--primary-purple);
        }

        .period-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            justify-content: center;
        }

        .period-btn {
            padding: 8px 16px;
            border: 2px solid var(--primary-purple);
            background: var(--card-bg);
            color: var(--text-secondary);
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .period-btn.active {
            background: linear-gradient(135deg, var(--primary-purple), var(--primary-orange));
            color: white;
        }

        .period-btn:hover {
            background: var(--primary-purple);
            color: white;
        }
    </style>
</head>
<body>
    <div class="bg-animation"></div>
    
    @include('components.header')

<div class="analyst-dashboard">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-chart-line"></i>
            Аналитический дашборд
        </h1>
    </div>

    <div class="period-selector">
        <button class="period-btn" data-period="month">Месяц</button>
        <button class="period-btn active" data-period="quarter">Квартал</button>
        <button class="period-btn" data-period="year">Год</button>
    </div>

    <!-- KPI метрики -->
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-value" id="total-projects">{{ $kpis['total_projects'] ?? 0 }}</div>
            <div class="kpi-label">Всего проектов</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-value" id="active-projects">{{ $kpis['active_projects'] ?? 0 }}</div>
            <div class="kpi-label">Активных проектов</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-value" id="total-revenue">{{ number_format($kpis['total_revenue'] ?? 0, 0, ',', ' ') }} ₽</div>
            <div class="kpi-label">Общая выручка</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-value" id="new-projects">{{ $kpis['new_projects'] ?? 0 }}</div>
            <div class="kpi-label">Новых проектов</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-value" id="completed-projects">{{ $kpis['completed_projects'] ?? 0 }}</div>
            <div class="kpi-label">Завершенных</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-value" id="avg-duration">{{ round($kpis['avg_project_duration'] ?? 0) }} дн.</div>
            <div class="kpi-label">Средняя длительность</div>
        </div>
    </div>

    <!-- Диаграммы -->
    <div class="charts-grid">
        <div class="chart-card">
            <h3 class="chart-title">
                <i class="fas fa-chart-pie"></i>
                Распределение проектов по этапам
            </h3>
            <div class="chart-container">
                <canvas id="projectsByStageChart"></canvas>
            </div>
        </div>
        <div class="chart-card">
            <h3 class="chart-title">
                <i class="fas fa-chart-bar"></i>
                Выручка по менеджерам
            </h3>
            <div class="chart-container">
                <canvas id="revenueByManagerChart"></canvas>
            </div>
        </div>
        <div class="chart-card">
            <h3 class="chart-title">
                <i class="fas fa-chart-line"></i>
                Динамика выручки
            </h3>
            <div class="chart-container">
                <canvas id="revenueDynamicsChart"></canvas>
            </div>
        </div>
        <div class="chart-card">
            <h3 class="chart-title">
                <i class="fas fa-clock"></i>
                Среднее время на этапах
            </h3>
            <div class="chart-container">
                <canvas id="stageDurationChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Последние изменения -->
    <div class="recent-changes">
        <h3 class="chart-title">Последние изменения</h3>
        <div id="recent-changes-list">
            @foreach($recentChanges as $change)
            <div class="change-item">
                <div class="change-icon" style="background: {{ $change->change_type === 'stage_change' ? '#10b981' : '#f59e0b' }}; color: white;">
                    @if($change->change_type === 'stage_change') 📊
                    @elseif($change->change_type === 'revenue_change') 💰
                    @elseif($change->change_type === 'project_created') ➕
                    @else 🔄
                    @endif
                </div>
                <div class="change-content">
                    <div class="change-text">
                        <strong>{{ $change->user->fio }}</strong>
                        @if($change->change_type === 'stage_change')
                            изменил этап проекта <strong>{{ $change->project->name }}</strong>
                        @elseif($change->change_type === 'revenue_change')
                            изменил выручку проекта <strong>{{ $change->project->name }}</strong>
                        @elseif($change->change_type === 'project_created')
                            создал проект <strong>{{ $change->project->name }}</strong>
                        @else
                            изменил проект <strong>{{ $change->project->name }}</strong>
                        @endif
                    </div>
                    <div class="change-time">{{ $change->created_at->diffForHumans() }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Инициализация диаграмм
    initCharts();

    // Обработчики для переключения периода
    document.querySelectorAll('.period-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.period-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const period = this.dataset.period;
            loadDashboardData(period);
        });
    });

    function loadDashboardData(period) {
        fetch(`{{ route('analyst.api.dashboard') }}?period=${period}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateKPIs(data.kpis);
                    updateCharts(data.charts);
                }
            })
            .catch(error => console.error('Error:', error));
    }

    function updateKPIs(kpis) {
        document.getElementById('total-projects').textContent = kpis.total_projects;
        document.getElementById('active-projects').textContent = kpis.active_projects;
        document.getElementById('total-revenue').textContent = new Intl.NumberFormat('ru-RU').format(kpis.total_revenue) + ' ₽';
        document.getElementById('new-projects').textContent = kpis.new_projects;
        document.getElementById('completed-projects').textContent = kpis.completed_projects;
        document.getElementById('avg-duration').textContent = Math.round(kpis.avg_project_duration) + ' дн.';
    }

    function initCharts() {
        const colors = {
            purple: 'rgba(139, 92, 246, 0.8)',
            orange: 'rgba(249, 115, 22, 0.8)',
            blue: 'rgba(59, 130, 246, 0.8)',
            green: 'rgba(16, 185, 129, 0.8)',
            red: 'rgba(239, 68, 68, 0.8)',
            yellow: 'rgba(245, 158, 11, 0.8)',
            pink: 'rgba(236, 72, 153, 0.8)',
            indigo: 'rgba(99, 102, 241, 0.8)'
        };

        const gradientColors = [
            'linear-gradient(135deg, #8b5cf6, #f97316)',
            'linear-gradient(135deg, #3b82f6, #10b981)',
            'linear-gradient(135deg, #ef4444, #f59e0b)',
            'linear-gradient(135deg, #6366f1, #8b5cf6)'
        ];

        Chart.defaults.color = '#cbd5e1';
        Chart.defaults.borderColor = 'rgba(51, 65, 85, 0.3)';
        Chart.defaults.font.family = "'Inter', sans-serif";

        const stageColors = {!! json_encode($chartData['projects_by_stage']->map(function($stage) {
            return $stage['color'] ?? '#8b5cf6';
        })) !!};

        new Chart(document.getElementById('projectsByStageChart'), {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($chartData['projects_by_stage']->pluck('name')) !!},
                datasets: [{
                    data: {!! json_encode($chartData['projects_by_stage']->pluck('count')) !!},
                    backgroundColor: stageColors,
                    borderWidth: 0,
                    hoverBorderWidth: 3,
                    hoverBorderColor: '#8b5cf6'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                animation: {
                    animateRotate: true,
                    duration: 2000
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            usePointStyle: true,
                            font: {
                                size: 13
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        padding: 12,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        borderColor: '#8b5cf6',
                        borderWidth: 1,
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

        new Chart(document.getElementById('revenueByManagerChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartData['revenue_by_manager']->pluck('name')) !!},
                datasets: [{
                    label: 'Выручка',
                    data: {!! json_encode($chartData['revenue_by_manager']->pluck('revenue')) !!},
                    backgroundColor: [
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(249, 115, 22, 0.8)',
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(236, 72, 153, 0.8)',
                        'rgba(99, 102, 241, 0.8)'
                    ],
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                animation: {
                    duration: 1500,
                    easing: 'easeInOutQuart'
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        padding: 12,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        callbacks: {
                            label: function(context) {
                                return new Intl.NumberFormat('ru-RU', {
                                    style: 'currency',
                                    currency: 'RUB',
                                    minimumFractionDigits: 0
                                }).format(context.parsed.y);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(51, 65, 85, 0.3)'
                        },
                        ticks: {
                            callback: function(value) {
                                return new Intl.NumberFormat('ru-RU').format(value) + ' ₽';
                            },
                            font: {
                                size: 12
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 12
                            }
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById('revenueDynamicsChart'), {
            type: 'line',
            data: {
                labels: {!! json_encode($chartData['revenue_dynamics']->pluck('period')) !!},
                datasets: [{
                    label: 'Выручка',
                    data: {!! json_encode($chartData['revenue_dynamics']->pluck('revenue')) !!},
                    borderColor: 'rgb(139, 92, 246)',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    pointBackgroundColor: 'rgb(139, 92, 246)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                animation: {
                    duration: 2000
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                return 'Выручка: ' + new Intl.NumberFormat('ru-RU', {
                                    style: 'currency',
                                    currency: 'RUB',
                                    minimumFractionDigits: 0
                                }).format(context.parsed.y);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(51, 65, 85, 0.3)'
                        },
                        ticks: {
                            callback: function(value) {
                                return new Intl.NumberFormat('ru-RU').format(value) + ' ₽';
                            },
                            font: {
                                size: 12
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 12
                            }
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById('stageDurationChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartData['stage_duration']->pluck('field_name')) !!},
                datasets: [{
                    label: 'Дней',
                    data: {!! json_encode($chartData['stage_duration']->pluck('avg_duration')) !!},
                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                indexAxis: 'y',
                animation: {
                    duration: 1500
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                return 'Среднее время: ' + Math.round(context.parsed.x) + ' дней';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(51, 65, 85, 0.3)'
                        },
                        ticks: {
                            font: {
                                size: 12
                            }
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 12
                            }
                        }
                    }
                }
            }
        });
    }

    function updateCharts(charts) {
        // Обновление диаграмм при смене периода
        // Здесь можно добавить логику обновления существующих диаграмм
    }
});
</script>
</body>
</html>
