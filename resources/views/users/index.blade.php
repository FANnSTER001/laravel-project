<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Список пользователей</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 40px;
        }
        .wrapper {
            max-width: 800px;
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
        .top-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #0066cc;
            text-decoration: none;
        }
        .top-link:hover {
            text-decoration: underline;
        }
        ul {
            list-style-type: none;
            padding: 0;
        }
        li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .btn-edit {
            color: #0066cc;
            text-decoration: none;
        }
        .btn-delete {
            background: #fff;
            border: 1px solid #ccc;
            padding: 5px 10px;
            cursor: pointer;
            color: #333;
        }
        .btn-delete:hover {
            background: #f0f0f0;
        }
        .pagination {
            margin-top: 20px;
        }
        .success-msg {
            background: #e6ffe6;
            color: #006600;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccffcc;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <h1>Список пользователей</h1>
        
        @if(session('success'))
            <div class="success-msg">{{ session('success') }}</div>
        @endif

        <a href="{{ route('users.create') }}" class="top-link">Добавить нового пользователя</a>
        
        <ul>
            @foreach ($users as $user)
                <li>
                    <span>{{ $user->name }} ({{ $user->email }})</span>
                    <div class="actions">
                        <a href="{{ route('users.show', $user) }}" class="btn-edit">Просмотр</a>
                        <a href="{{ route('users.edit', $user) }}" class="btn-edit">Редактировать</a>
                        <form action="{{ route('users.destroy', $user) }}" method="POST" style="margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Удалить</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
        
        <div class="pagination">
            {{ $users->links() }}
        </div>
    </div>
</body>
</html>