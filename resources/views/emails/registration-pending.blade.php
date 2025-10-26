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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Ростелеком Бизнес</h1>
            <p>Система управления проектами</p>
        </div>
        
        <div class="content">
            <h2>Добро пожаловать, {{ $user->fio }}!</h2>
            
            <p>Спасибо за регистрацию в системе Ростелеком Бизнес.</p>
            
            <p>Ваш аккаунт успешно создан и ожидает активации администратором. Мы отправим вам письмо с паролем для входа в систему после того, как администратор активирует ваш аккаунт.</p>
            
            <p><strong>Ваши данные для регистрации:</strong></p>
            <ul>
                <li>ФИО: {{ $user->fio }}</li>
                <li>Email: {{ $user->email }}</li>
            </ul>
            
            <p>Пожалуйста, ожидайте активации аккаунта. Обычно это занимает не более 24 часов.</p>
            
            <p>Если у вас возникнут вопросы, свяжитесь с нами по электронной почте.</p>
            
            <p>С уважением,<br>Команда Ростелеком Бизнес</p>
        </div>
        
        <div class="footer">
            <p>&copy; 2024 Ростелеком Бизнес. Все права защищены.</p>
        </div>
    </div>
</body>
</html>
