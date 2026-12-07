<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Информация о пользователе</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 40px;
        }
        .wrapper {
            max-width: 500px;
            margin: 0 auto;
            background: #fff;
            padding: 20px 30px;
            border: 1px solid #ddd;
        }
        h1 {
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-top: 0;
        }
        .info-row {
            margin-bottom: 10px;
        }
        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 100px;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #0066cc;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <h1>Пользователь: {{ $user->name }}</h1>
        
        <div class="info-row">
            <span class="info-label">ID:</span> {{ $user->id }}
        </div>
        <div class="info-row">
            <span class="info-label">Email:</span> {{ $user->email }}
        </div>
        <div class="info-row">
            <span class="info-label">Дата регистрации:</span> {{ $user->created_at->format('d.m.Y H:i') }}
        </div>

        <a href="{{ route('users.index') }}" class="back-link">← Назад к списку</a>
    </div>
</body>
</html>