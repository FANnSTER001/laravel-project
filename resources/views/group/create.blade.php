<!DOCTYPE html>
<html>
<head>
    <title>Создать группу</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Создание новой группы</h2>
    <form action="{{ route('groups.store') }}" method="POST">
        @csrf
        
        <div style="margin-bottom: 10px;">
            <label>Название группы:</label><br>
            <input type="text" name="name" required>
        </div>
        
        <div style="margin-bottom: 10px;">
            <label>Курс:</label><br>
            <input type="number" name="course" required>
        </div>
        
        <div style="margin-bottom: 10px;">
            <label>Специальность:</label><br>
            <input type="text" name="specialty" required>
        </div>
        
        <button type="submit" style="padding: 5px 15px;">Создать</button>
    </form>
</body>
</html>