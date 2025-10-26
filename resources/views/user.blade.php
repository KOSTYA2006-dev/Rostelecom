<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ростелеком Бизнес - Личный кабинет</title>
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

        .nav-buttons {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .auth-links {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .auth-link {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }

        .auth-link:hover {
            background: rgba(139, 92, 246, 0.1);
            color: var(--primary-purple);
        }

        .auth-link.active {
            background: var(--gradient-primary);
            color: white;
        }

        /* Main Container */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 6rem 2rem 2rem;
        }

        /* Navigation */
        .nav-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .nav-button {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            padding: 1.5rem;
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-lg);
        }

        .nav-button:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary-purple);
        }

        .nav-button.active {
            background: var(--gradient-primary);
            color: white;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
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

        .stat-content h3 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 1rem;
        }

        .stat-number {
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

        .stat-change.neutral {
            color: var(--text-muted);
        }

        /* Section */
        section {
            background: var(--card-bg);
            border-radius: 1.5rem;
            padding: 2rem;
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
            box-shadow: var(--shadow-lg);
        }

        section h2 {
            font-size: 1.8rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.5rem;
        }

        /* Managers Grid */
        .managers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .manager-card {
            background: var(--dark-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .manager-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-purple);
        }

        .manager-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .manager-info h3 {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .manager-position {
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .manager-rating {
            background: var(--gradient-primary);
            padding: 0.5rem 1rem;
            border-radius: 1rem;
            color: white;
            font-weight: 700;
        }

        .manager-stats {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
        }

        .manager-stat {
            display: flex;
            flex-direction: column;
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--text-secondary);
            margin-bottom: 0.25rem;
        }

        .stat-value {
            font-weight: 700;
            color: var(--text-primary);
        }

        /* Services Grid */
        .services-container {
            display: grid;
            gap: 1.5rem;
        }

        .service-item {
            background: var(--dark-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .service-item:hover {
            transform: translateX(5px);
            border-color: var(--primary-purple);
        }

        .service-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .service-name {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .service-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .service-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .service-stat {
            display: flex;
            flex-direction: column;
        }

        .service-progress {
            margin-top: 1rem;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: var(--border-color);
            border-radius: 4px;
            overflow: hidden;
            margin-top: 0.5rem;
        }

        .progress-fill {
            height: 100%;
            background: var(--gradient-primary);
            border-radius: 4px;
        }

        /* History Section */
        .history-section {
            background: var(--card-bg);
            border-radius: 1.5rem;
            padding: 2rem;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-lg);
        }

        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .history-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .refresh-btn {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .refresh-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3);
        }

        .history-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .history-item {
            background: var(--dark-bg);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s ease;
        }

        .history-item:hover {
            transform: translateX(5px);
            border-color: var(--primary-purple);
        }

        .history-icon {
            width: 3rem;
            height: 3rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .history-icon.stage {
            background: var(--gradient-primary);
        }

        .history-icon.revenue {
            background: linear-gradient(135deg, var(--primary-orange), #fb923c);
        }

        .history-icon.comment {
            background: linear-gradient(135deg, var(--primary-blue), #60a5fa);
        }

        .history-content {
            flex: 1;
        }

        .history-text {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .history-time {
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .managers-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
            
            .nav-buttons {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .main-container {
                padding: 6rem 1rem 2rem;
            }
            
            section {
                padding: 1.5rem;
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
                <i class="fas fa-tachometer-alt"></i>
                Ростелеком Бизнес
            </div>
            <div class="auth-links">
                <span class="auth-link">Роль: {{ auth()->user()->role ?? 'Пользователь' }}</span>
                <a href="{{ route('main') }}" class="auth-link active">{{ auth()->user()->fio ?? 'Пользователь' }}</a>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="main-container">
        <!-- Navigation -->
        <div class="nav-buttons">
            <a href="{{ route('projects') }}" class="nav-button">
                <i class="fas fa-project-diagram"></i>
                Проекты
            </a>
            <a href="{{ route('user.dashboard') }}" class="nav-button active">
                <i class="fas fa-tachometer-alt"></i>
                Дашборд
            </a>
            <a href="{{ route('reports') }}" class="nav-button">
                <i class="fas fa-chart-bar"></i>
                Отчеты
            </a>
            <a href="{{ route('main') }}" class="nav-button">
                <i class="fas fa-home"></i>
                Главная
            </a>
        </div>

        <!-- Stats Overview -->
        <section class="stats-overview">
                <h2>Общие показатели</h2>
                 <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-content">
                        <h3>Всего проектов</h3>
                        <div class="stat-number">{{ $stats['total_projects'] ?? 0 }}</div>
                        <div class="stat-change {{ ($stats['projects_change'] ?? 0) > 0 ? 'positive' : 'negative' }}">
                            <i class="fas fa-arrow-{{ ($stats['projects_change'] ?? 0) > 0 ? 'up' : 'down' }}"></i>
                            {{ ($stats['projects_change'] ?? 0) > 0 ? '+' : '' }}{{ $stats['projects_change'] ?? 0 }}% за месяц
                        </div>
                    </div>
                </div>
                
                    <div class="stat-card">
                        <div class="stat-content">
                        <h3>Выручка</h3>
                        <div class="stat-number">₽{{ number_format($stats['total_revenue'] ?? 0, 0, ',', ' ') }}</div>
                        <div class="stat-change {{ ($stats['revenue_change'] ?? 0) > 0 ? 'positive' : 'negative' }}">
                            <i class="fas fa-arrow-{{ ($stats['revenue_change'] ?? 0) > 0 ? 'up' : 'down' }}"></i>
                            {{ ($stats['revenue_change'] ?? 0) > 0 ? '+' : '' }}{{ $stats['revenue_change'] ?? 0 }}% за месяц
                        </div>
                    </div>
                </div>
                
                    <div class="stat-card">
                        <div class="stat-content">
                            <h3>Активные менеджеры</h3>
                        <div class="stat-number">{{ $stats['active_managers'] ?? 0 }}</div>
                        <div class="stat-change neutral">
                            <i class="fas fa-users"></i>
                            Работают в системе
                        </div>
                    </div>
                </div>
                
                    <div class="stat-card">
                        <div class="stat-content">
                            <h3>Проекты в работе</h3>
                        <div class="stat-number">{{ $stats['active_projects'] ?? 0 }}</div>
                        <div class="stat-change positive">
                            <i class="fas fa-play-circle"></i>
                            Активные проекты
                        </div>
                        </div>
                    </div>
                </div>
            </section>

        <!-- Managers Stats -->
             <section class="managers-stats">
                <h2>Статистика по менеджерам</h2>
                <div class="managers-grid">
                @forelse($managersStats ?? [] as $manager)
                    <div class="manager-card">
                        <div class="manager-header">
                            <div class="manager-info">
                            <h3>{{ $manager['name'] ?? 'Неизвестный' }}</h3>
                            <span class="manager-position">{{ $manager['position'] ?? 'Менеджер проектов' }}</span>
                        </div>
                        <div class="manager-rating">
                            {{ $manager['rating'] ?? '0.0' }}
                            </div>
                        </div>
                        <div class="manager-stats">
                            <div class="manager-stat">
                                <span class="stat-label">Проекты:</span>
                            <span class="stat-value">{{ $manager['projects_count'] ?? 0 }}</span>
                            </div>
                            <div class="manager-stat">
                                <span class="stat-label">Выручка:</span>
                            <span class="stat-value">₽{{ number_format($manager['revenue'] ?? 0, 0, ',', ' ') }}</span>
                        </div>
                    </div>
                </div>
                @empty
                    <div class="manager-card">
                        <div class="manager-header">
                            <div class="manager-info">
                            <h3>Нет данных</h3>
                            <span class="manager-position">Менеджеры не найдены</span>
                        </div>
                    </div>
                </div>
                @endforelse
                </div>
            </section>

        <!-- Services Stats -->
                <section class="services-stats">
                    <h2>Статистика по услугам</h2>
                <div class="services-container">
                @forelse($servicesStats ?? [] as $service)
                    <div class="service-item">
                    <div class="service-header">
                        <div class="service-name">{{ $service['name'] ?? 'Неизвестная услуга' }}</div>
                        <div class="service-badge" style="background: rgba(139, 92, 246, 0.2); color: var(--primary-purple);">
                            {{ $service['percentage'] ?? 0 }}% от общей выручки
                        </div>
                    </div>
                            <div class="service-stats">
                        <div class="service-stat">
                            <span class="stat-label">Количество проектов</span>
                            <span class="stat-value">{{ $service['projects_count'] ?? 0 }}</span>
                        </div>
                        <div class="service-stat">
                            <span class="stat-label">Средняя стоимость</span>
                            <span class="stat-value">₽{{ number_format($service['avg_cost'] ?? 0, 0, ',', ' ') }}</span>
                        </div>
                        <div class="service-stat">
                            <span class="stat-label">Среднее время</span>
                            <span class="stat-value">{{ $service['avg_time'] ?? 0 }} дней</span>
                        </div>
                    </div>
                    <div class="service-progress">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <span style="color: var(--text-secondary); font-size: 0.9rem;">Прогресс выполнения</span>
                            <span style="color: var(--text-primary); font-weight: 600;">{{ $service['percentage'] ?? 0 }}%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ $service['percentage'] ?? 0 }}%"></div>
                        </div>
                    </div>
                </div>
                @empty
                    <div class="service-item">
                    <div class="service-header">
                        <div class="service-name">Нет данных</div>
                        </div>
                </div>
                @endforelse
                </div>
                </section>

        <!-- Recent Changes -->
        <div class="history-section">
            <div class="history-header">
                <h3 class="history-title">Последние изменения</h3>
                <button class="refresh-btn" onclick="refreshHistory()">
                    <i class="fas fa-sync-alt"></i>
                    Обновить
                </button>
            </div>
            <div class="history-list" id="history-list">
                @forelse($recentChanges ?? [] as $change)
                <div class="history-item">
                    <div class="history-icon {{ $change->change_type ?? 'comment' }}">
                        <i class="fas fa-{{ $change->change_type == 'stage' ? 'exchange-alt' : ($change->change_type == 'revenue' ? 'dollar-sign' : 'comment') }}"></i>
                    </div>
                    <div class="history-content">
                        <div class="history-text">
                            {{ $change->change_type ?? 'Неизвестно' }}: {{ $change->old_value ?? '' }} → {{ $change->new_value ?? '' }}
                        </div>
                        <div class="history-time">
                            <i class="fas fa-user"></i> {{ $change->user->fio ?? 'Пользователь' }} • {{ $change->created_at->format('d.m.Y H:i') ?? '' }}
                        </div>
                    </div>
                        </div>
                @empty
                <div class="history-item">
                    <div class="history-content">
                        <div class="history-text">Нет изменений</div>
                    </div>
                </div>
                @endforelse
                            </div>
                            </div>
                            </div>

    <script>
        function refreshHistory() {
            const btn = event.target.closest('.refresh-btn');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Загрузка...';
            btn.disabled = true;

            fetch('{{ route("user.history") }}', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateHistoryList(data.data.data);
                    showNotification('История обновлена!', 'success');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Ошибка при обновлении истории', 'error');
            })
            .finally(() => {
                btn.innerHTML = '<i class="fas fa-sync-alt"></i> Обновить';
                btn.disabled = false;
            });
        }

        function updateHistoryList(changes) {
            const list = document.getElementById('history-list');
            
            if (!changes || changes.length === 0) {
                list.innerHTML = '<div class="history-item"><div class="history-content"><div class="history-text">Нет изменений</div></div></div>';
                return;
            }

            list.innerHTML = changes.map(change => {
                const type = change.change_type || 'comment';
                const icon = type === 'stage' ? 'exchange-alt' : (type === 'revenue' ? 'dollar-sign' : 'comment');
                const className = type;
                
                return `
                    <div class="history-item">
                        <div class="history-icon ${className}">
                            <i class="fas fa-${icon}"></i>
                        </div>
                        <div class="history-content">
                            <div class="history-text">
                                ${change.change_type}: ${change.old_value || ''} → ${change.new_value || ''}
                            </div>
                            <div class="history-time">
                                <i class="fas fa-user"></i> ${change.user?.fio || 'Пользователь'} • ${new Date(change.created_at).toLocaleString('ru-RU')}
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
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
                    if (notification.parentNode) {
                        document.body.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }
    </script>
 </body>
 </html>