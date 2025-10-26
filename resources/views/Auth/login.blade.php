<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ростелеком Бизнес - Вход в систему</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/admin/admin-main.css">
    <link rel="stylesheet" href="./assets/css/header/header.css">
    <link rel="stylesheet" href="assets/css/user.css">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }
        
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-header h1 {
            color: #2d3748;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .login-header p {
            color: #718096;
            font-size: 16px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            color: #4a5568;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
        }
        
        .login-footer {
            text-align: center;
            margin-top: 30px;
        }
        
        .login-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        
        .login-footer a:hover {
            text-decoration: underline;
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-error {
            background-color: #fed7d7;
            color: #c53030;
            border: 1px solid #feb2b2;
        }
        
        .alert-success {
            background-color: #c6f6d5;
            color: #2f855a;
            border: 1px solid #9ae6b4;
        }
        
        .test-accounts {
            background: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
        }
        
        .test-accounts h3 {
            color: #2d3748;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .test-account {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .test-account:last-child {
            border-bottom: none;
        }
        
        .test-account-info {
            flex: 1;
        }
        
        .test-account-role {
            font-size: 12px;
            color: #718096;
            font-weight: 500;
        }
        
        .test-account-email {
            font-size: 14px;
            color: #2d3748;
            font-weight: 500;
        }
        
        .test-account-password {
            font-size: 12px;
            color: #718096;
        }
        
        .copy-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1>Ростелеком Бизнес</h1>
                <p>Вход в систему</p>
        </div>

            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
    </div>
            @endif
            
            @if (session('csrf_error'))
                <div class="alert alert-error">
                    {{ session('csrf_error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
        </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="login-form">
                @csrf
            <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                    <label class="form-label" for="password">Пароль</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn-login">
                    Войти в систему
                </button>
            </form>

            <div class="login-footer">
                <a href="{{ route('main') }}">На главную</a>
            </div>

            <!-- Тестовые аккаунты -->
            <div class="test-accounts">
                <h3>Тестовые аккаунты:</h3>
                
                <div class="test-account">
                    <div class="test-account-info">
                        <div class="test-account-role">Администратор</div>
                        <div class="test-account-email">admin@rostel.ru</div>
                        <div class="test-account-password">admin123</div>
                    </div>
                    <button class="copy-btn" onclick="fillCredentials('admin@rostel.ru', 'admin123')">Заполнить</button>
                </div>

                <div class="test-account">
                    <div class="test-account-info">
                        <div class="test-account-role">Аналитик</div>
                        <div class="test-account-email">analyst@rostel.ru</div>
                        <div class="test-account-password">analyst123</div>
                    </div>
                    <button class="copy-btn" onclick="fillCredentials('analyst@rostel.ru', 'analyst123')">Заполнить</button>
                </div>

                <div class="test-account">
                    <div class="test-account-info">
                        <div class="test-account-role">Пользователь</div>
                        <div class="test-account-email">user@rostel.ru</div>
                        <div class="test-account-password">user123</div>
                    </div>
                    <button class="copy-btn" onclick="fillCredentials('user@rostel.ru', 'user123')">Заполнить</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillCredentials(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }

        // Обычная отправка формы (без AJAX)
        // Форма будет отправлена стандартным способом с CSRF токеном
    </script>
</body>
</html>