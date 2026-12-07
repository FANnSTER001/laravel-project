<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Добавление студента</title>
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
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 14px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        .error-text {
            color: red;
            font-size: 12px;
            margin-top: 5px;
        }
        .error-box {
            background: #ffe6e6;
            color: red;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ffcccc;
        }
        .error-box ul {
            margin: 0;
            padding-left: 20px;
        }
        button {
            padding: 8px 15px;
            background: #eee;
            border: 1px solid #ccc;
            cursor: pointer;
            margin-right: 10px;
        }
        button:hover {
            background: #ddd;
        }
        .btn-submit {
            background: #0066cc;
            color: white;
            border-color: #0055aa;
        }
        .btn-submit:hover {
            background: #0055aa;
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
        <h1>Добавить студента</h1>

        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label>Имя</label>
                <input type="text" name="firstName" value="{{ old('firstName') }}">
                @error('firstName') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Фамилия</label>
                <input type="text" name="lastName" value="{{ old('lastName') }}">
                @error('lastName') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Отчество</label>
                <input type="text" name="middleName" value="{{ old('middleName') }}">
                @error('middleName') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}">
                @error('email') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Телефон</label>
                <input type="text" name="phone" value="{{ old('phone') }}">
                @error('phone') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Дата рождения</label>
                <input type="date" name="birthDate" value="{{ old('birthDate') }}">
                @error('birthDate') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Группа</label>
                <select name="group_id">
                    <option value="">Выберите группу</option>
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}" {{ old('group_id') == $group->id ? 'selected' : '' }}>
                            {{ $group->name }}
                        </option>
                    @endforeach
                </select>
                @error('group_id') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" style="display: flex; align-items: center;">
                <input type="checkbox" name="isActive" value="1" checked style="width: auto; margin-right: 10px;">
                <label style="margin: 0;">Активен</label>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn-submit">Добавить</button>
                <button type="reset">Очистить</button>
            </div>
        </form>
        
        <a href="{{ route('students.index') }}" class="back-link">← Назад к списку</a>
    </div>
</body>
</html>