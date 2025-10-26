<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Активация аккаунта</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: #4CAF50;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 0 0 5px 5px;
            border: 1px solid #ddd;
            border-top: none;
        }
        .credentials {
            background: #fff;
            border: 2px solid #4CAF50;
            border-radius: 5px;
            padding: 15px;
            margin: 15px 0;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }
        .btn {
            display: inline-block;
            background: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
<div class="header">
    <h1>Ваш аккаунт активирован!</h1>
</div>

<div class="content">
    <p>Здравствуйте, <strong>{{ $user->name }}</strong>!</p>

    <p>Администратор активировал вашу учетную запись в системе.</p>

    <div class="credentials">
        <h3>Данные для входа:</h3>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Пароль:</strong> {{ $password }}</p>
        <p><strong>Роль:</strong>
            @if($user->role === 'user')
                Пользователь
            @elseif($user->role === 'analyst')
                Аналитик
            @elseif($user->role === 'admin')
                Администратор
            @endif
        </p>
    </div>

    <p>Для входа в систему нажмите на кнопку ниже:</p>

    <a href="{{ url('/login') }}" class="btn">Войти в систему</a>

    <p>После первого входа рекомендуется сменить пароль в личном кабинете.</p>

    <div class="footer">
        <p>Это письмо отправлено автоматически. Пожалуйста, не отвечайте на него.</p>
        <p>Если вы не регистрировались в нашей системе, проигнорируйте это письмо.</p>
    </div>
</div>
</body>
</html>
