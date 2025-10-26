<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ростелеком Бизнес - Создание администратора</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .admin-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            padding: 50px;
            width: 100%;
            max-width: 500px;
            position: relative;
            overflow: hidden;
        }
        
        .admin-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #feca57);
        }
        
        .admin-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .admin-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
            color: white;
        }
        
        .admin-title {
            color: #2d3748;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .admin-subtitle {
            color: #718096;
            font-size: 16px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            color: #4a5568;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .form-control {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8fafc;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .role-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .role-option {
            position: relative;
        }
        
        .role-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }
        
        .role-option label {
            display: block;
            padding: 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8fafc;
        }
        
        .role-option input[type="radio"]:checked + label {
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .role-icon {
            font-size: 24px;
            margin-bottom: 8px;
            display: block;
        }
        
        .role-name {
            font-weight: 600;
            font-size: 14px;
        }
        
        .btn-create {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 18px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-create:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }
        
        .btn-create:active {
            transform: translateY(-1px);
        }
        
        .admin-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }
        
        .admin-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            margin: 0 10px;
        }
        
        .admin-footer a:hover {
            text-decoration: underline;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .alert-error {
            background: linear-gradient(135deg, #fed7d7 0%, #feb2b2 100%);
            color: #c53030;
            border: 1px solid #feb2b2;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #c6f6d5 0%, #9ae6b4 100%);
            color: #2f855a;
            border: 1px solid #9ae6b4;
        }
        
        .security-badge {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
        }
        
        .password-strength {
            margin-top: 10px;
            font-size: 12px;
            color: #718096;
        }
        
        .strength-bar {
            height: 4px;
            background: #e2e8f0;
            border-radius: 2px;
            margin-top: 5px;
            overflow: hidden;
        }
        
        .strength-fill {
            height: 100%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }
        
        .strength-weak { background: #ff6b6b; width: 25%; }
        .strength-medium { background: #feca57; width: 50%; }
        .strength-strong { background: #48dbfb; width: 75%; }
        .strength-very-strong { background: #0abde3; width: 100%; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <div class="admin-icon">👑</div>
            <div class="security-badge">🔐 СИСТЕМА АДМИНИСТРАТОРА</div>
            <h1 class="admin-title">Создание администратора</h1>
            <p class="admin-subtitle">Создайте нового администратора системы</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    {{ $error }}
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.create') }}" id="admin-create-form">
            @csrf
            
            <div class="form-group">
                <label class="form-label" for="fio">Полное имя</label>
                <input type="text" id="fio" name="fio" class="form-control" value="{{ old('fio') }}" required autofocus placeholder="Введите ФИО администратора">
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email адрес</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="admin@rostel.ru">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="password">Пароль</label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="Минимум 8 символов">
                    <div class="password-strength" id="password-strength"></div>
                    <div class="strength-bar">
                        <div class="strength-fill" id="strength-fill"></div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Подтверждение</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required placeholder="Повторите пароль">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Роль администратора</label>
                <div class="role-selector">
                    <div class="role-option">
                        <input type="radio" id="role_admin" name="role" value="admin" {{ old('role') == 'admin' ? 'checked' : '' }} required>
                        <label for="role_admin">
                            <span class="role-icon">👑</span>
                            <div class="role-name">Администратор</div>
                        </label>
                    </div>
                    <div class="role-option">
                        <input type="radio" id="role_analyst" name="role" value="analyst" {{ old('role') == 'analyst' ? 'checked' : '' }}>
                        <label for="role_analyst">
                            <span class="role-icon">📊</span>
                            <div class="role-name">Аналитик</div>
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-create">
                Создать администратора
            </button>
        </form>

        <div class="admin-footer">
            <a href="{{ route('login') }}">Вход в систему</a>
            <a href="{{ route('main') }}">На главную</a>
        </div>
    </div>

    <script>
        // AJAX отправка формы
        document.getElementById('admin-create-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('{{ route("admin.create") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Администратор успешно создан!');
                    window.location.href = data.redirect || '{{ route("login") }}';
                } else {
                    if (data.errors) {
                        let errorMessage = 'Ошибки валидации:\n';
                        for (let field in data.errors) {
                            errorMessage += data.errors[field].join('\n') + '\n';
                        }
                        alert(errorMessage);
                    } else {
                        alert(data.message || 'Ошибка при создании администратора');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                this.submit();
            });
        });

        // Проверка силы пароля
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthText = document.getElementById('password-strength');
            const strengthFill = document.getElementById('strength-fill');
            
            let strength = 0;
            let strengthText_content = '';
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            
            strengthFill.className = 'strength-fill';
            
            if (password.length === 0) {
                strengthText_content = '';
            } else if (strength <= 2) {
                strengthText_content = 'Слабый пароль';
                strengthFill.classList.add('strength-weak');
            } else if (strength === 3) {
                strengthText_content = 'Средний пароль';
                strengthFill.classList.add('strength-medium');
            } else if (strength === 4) {
                strengthText_content = 'Хороший пароль';
                strengthFill.classList.add('strength-strong');
            } else {
                strengthText_content = 'Отличный пароль';
                strengthFill.classList.add('strength-very-strong');
            }
            
            strengthText.textContent = strengthText_content;
        });
    </script>
</body>
</html>
