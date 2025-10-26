<header class="unified-header">
    <div class="header-container">
        <div class="logo-section">
            <i class="fas fa-rocket"></i>
            <span>Ростелеком Бизнес</span>
        </div>
        
        @auth
        <nav class="header-nav">
            @if(auth()->user()->role === 'analyst')
                <a href="{{ route('analyst.dashboard') }}" class="nav-link {{ request()->routeIs('analyst.*') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Аналитика</span>
                </a>
            @endif
            
            <a href="{{ route('project.dashboard') }}" class="nav-link {{ request()->routeIs('project.dashboard') || request()->routeIs('projects') ? 'active' : '' }}">
                <i class="fas fa-project-diagram"></i>
                <span>Проекты</span>
            </a>
            
            @if(auth()->user()->role === 'user')
                <a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Дашборд</span>
                </a>
            @endif
            
            <a href="{{ route('reports') }}" class="nav-link {{ request()->routeIs('reports') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i>
                <span>Отчеты</span>
            </a>
            
            <a href="{{ route('kanban') }}" class="nav-link {{ request()->routeIs('kanban') ? 'active' : '' }}">
                <i class="fas fa-columns"></i>
                <span>Канбан</span>
            </a>
            
            <a href="{{ route('calendar') }}" class="nav-link {{ request()->routeIs('calendar') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i>
                <span>Календарь</span>
            </a>
            
            <a href="{{ route('settings') }}" class="nav-link {{ request()->routeIs('settings') ? 'active' : '' }}">
                <i class="fas fa-cog"></i>
                <span>Настройки</span>
            </a>
        </nav>
        
        <div class="header-user">
            <span class="user-role">{{ auth()->user()->role ?? 'Пользователь' }}</span>
            <span class="user-name">{{ auth()->user()->fio ?? 'Пользователь' }}</span>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
        @endauth
        
        @guest
        <div class="header-auth">
            <button onclick="openLoginModal()" class="auth-btn login-btn">
                <i class="fas fa-sign-in-alt"></i>
                <span>Вход</span>
            </button>
            <button onclick="openRegisterModal()" class="auth-btn register-btn">
                <i class="fas fa-user-plus"></i>
                <span>Регистрация</span>
            </button>
        </div>
        @endguest
    </div>
</header>

<style>
.unified-header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    background: rgba(15, 23, 42, 0.95);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(51, 65, 85, 0.5);
    padding: 0.75rem 0;
}

.header-container {
    max-width: 1600px;
    margin: 0 auto;
    padding: 0 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 2rem;
}

.logo-section {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 1.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, #8b5cf6, #f97316);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.logo-section i {
    color: #8b5cf6;
    font-size: 1.75rem;
}

.header-nav {
    display: flex;
    gap: 0.5rem;
    flex: 1;
    justify-content: center;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1rem;
    color: #cbd5e1;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.nav-link:hover {
    background: rgba(139, 92, 246, 0.1);
    color: #8b5cf6;
}

.nav-link.active {
    background: linear-gradient(135deg, rgba(139, 92, 246, 0.2), rgba(249, 115, 22, 0.2));
    color: #8b5cf6;
}

.nav-link i {
    font-size: 1rem;
}

.header-user {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.user-role {
    color: #f97316;
    font-weight: 600;
    font-size: 0.875rem;
}

.user-name {
    color: #f8fafc;
    font-weight: 500;
}

.logout-btn {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.3);
    color: #ef4444;
    padding: 0.5rem 0.75rem;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.logout-btn:hover {
    background: rgba(239, 68, 68, 0.2);
    border-color: #ef4444;
}

.header-auth {
    display: flex;
    gap: 0.75rem;
}

.auth-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1.25rem;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.login-btn {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    border: 1px solid rgba(59, 130, 246, 0.3);
}

.login-btn:hover {
    background: rgba(59, 130, 246, 0.2);
}

.register-btn {
    background: linear-gradient(135deg, #8b5cf6, #f97316);
    color: white;
}

.register-btn:hover {
    opacity: 0.9;
}

@media (max-width: 1200px) {
    .header-nav span {
        display: none;
    }
    
    .nav-link {
        padding: 0.625rem;
    }
}

@media (max-width: 768px) {
    .header-container {
        padding: 0 1rem;
        gap: 1rem;
    }
    
    .user-name {
        display: none;
    }
    
    .user-role {
        display: none;
    }
    
    .logo-section {
        font-size: 1.2rem;
    }
}
</style>

