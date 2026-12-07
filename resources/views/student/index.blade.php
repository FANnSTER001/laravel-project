<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Список студентов</title>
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
        .btn-action {
            color: #0066cc;
            text-decoration: none;
        }
        .btn-action:hover {
            text-decoration: underline;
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
    </style>
</head>
<body>
    <div class="wrapper">
        <h1>Список студентов</h1>
        <a href="{{ route('students.create') }}" class="top-link">Добавить нового студента</a>
        
        <ul>
            @foreach ($students as $student)
                <li>
                    <span>{{ $student->lastName }} {{ $student->firstName }} {{ $student->middleName }}</span>
                    <div class="actions">
                        <!-- ДОБАВЛЕНА ССЫЛКА НА ПРОСМОТР -->
                        <a href="{{ route('students.show', $student) }}" class="btn-action">Просмотр</a>
                        
                        <a href="{{ route('students.edit', $student) }}" class="btn-action">Редактировать</a>
                        <form action="{{ route('students.destroy', $student) }}" method="POST" style="margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Удалить</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
        
        <div class="pagination">
            {{ $students->links() }}
        </div>
    </div>
</body>
</html>