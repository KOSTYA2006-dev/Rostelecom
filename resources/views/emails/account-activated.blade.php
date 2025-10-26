<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background: #f4f4f4;
        }
        .container {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #8b5cf6, #f97316);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
            margin: -30px -30px 20px -30px;
        }
        .credentials-box {
            background: #f8f9fa;
            border-left: 4px solid #8b5cf6;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .credentials-box p {
            margin: 5px 0;
        }
        .password-box {
            background: #fff3cd;
            border: 2px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            color: #856404;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #8b5cf6, #f97316);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
        }
        .content {
            padding: 20px 0;
        }
        .footer {
            text-align: center;
            color: #666;
            font-size: 12px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .warning {
            background: #fff3cd;
            border: 1px solid #ffc107;
            padding: 10px;
            border-radius: 5px;
            color: #856404;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Ростелеком Бизнес</h1>
            <p>Система управления проектами</p>
        </div>
        
        <div class="content">
            <h2>Ваш аккаунт активирован!</h2>
            
            <p>Здравствуйте, {{ $user->fio }}!</p>
            
            <p>Ваш аккаунт успешно активирован администратором. Теперь вы можете войти в систему.</p>
            
            <div class="credentials-box">
                <p><strong>Ваши данные для входа:</strong></p>
                <p>Email: {{ $user->email }}</p>
                <p>Роль: {{ $roleName ?? 'Пользователь' }}</p>
            </div>
            
            <div class="password-box">
                Пароль для входа: {{ $password }}
            </div>
            
            <p class="warning">
                ⚠️ Для безопасности сохраните этот пароль и смените его после первого входа в систему!
            </p>
            
            <p style="text-align: center;">
                <a href="{{ $loginUrl }}" class="button">Войти в систему</a>
            </p>
            
            <p>Также вы можете войти по адресу: <a href="{{ $loginUrl }}">{{ $loginUrl }}</a></p>
            
            <p>После входа в систему:</p>
            <ol>
                <li>Перейдите в настройки профиля</li>
                <li>Смените пароль на свой личный</li>
                <li>Заполните дополнительную информацию, если требуется</li>
            </ol>
            
            <p>Если у вас возникнут проблемы со входом, свяжитесь с технической поддержкой.</p>
            
            <p>С уважением,<br>Команда Ростелеком Бизнес</p>
        </div>
        
        <div class="footer">
            <p>&copy; 2024 Ростелеком Бизнес. Все права защищены.</p>
        </div>
    </div>
</body>
</html>
