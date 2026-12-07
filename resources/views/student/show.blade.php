<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Информация о студенте</title>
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
            width: 150px;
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
        <h1>Студент: {{ $student->lastName }} {{ $student->firstName }}</h1>
        
        <div class="info-row">
            <span class="info-label">Отчество:</span> {{ $student->middleName }}
        </div>
        <div class="info-row">
            <span class="info-label">Email:</span> {{ $student->email }}
        </div>
        <div class="info-row">
            <span class="info-label">Телефон:</span> {{ $student->phone }}
        </div>
        <div class="info-row">
            <span class="info-label">Дата рождения:</span> {{ $student->birthDate->format('d.m.Y') }}
        </div>
        <div class="info-row">
            <span class="info-label">Группа:</span> {{ $student->group->name ?? 'Не назначена' }}
        </div>
        <div class="info-row">
            <span class="info-label">Статус:</span> {{ $student->isActive ? 'Активен' : 'Не активен' }}
        </div>

        <a href="{{ route('students.index') }}" class="back-link">← Назад к списку</a>
    </div>
</body>
</html>