<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ростелеком Бизнес - Спасибо за регистрацию</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .thank-you-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 60px 40px;
            text-align: center;
            max-width: 500px;
            width: 100%;
            margin: 20px;
        }
        
        .success-icon {
            font-size: 80px;
            color: #48bb78;
            margin-bottom: 30px;
        }
        
        h1 {
            color: #2d3748;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        p {
            color: #718096;
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            padding: 14px 30px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 16px;
            transition: transform 0.2s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .alert {
            background: #c6f6d5;
            color: #2f855a;
            border: 1px solid #9ae6b4;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="thank-you-container">
        <div class="success-icon">✅</div>
        
        <h1>Спасибо за регистрацию!</h1>
        
        @if (session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif
        
        <p>
            Ваша заявка на регистрацию успешно отправлена. 
            Администратор рассмотрит вашу заявку и активирует аккаунт в ближайшее время.
        </p>
        
        <p>
            После активации вы получите email с данными для входа в систему.
        </p>
        
        <a href="{{ route('main') }}" class="btn">На главную</a>
    </div>
</body>
</html>