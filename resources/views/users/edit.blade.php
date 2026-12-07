<h1>Редактировать пользователя</h1>
<form action="{{ route('users.update', $user) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="name" value="{{ $user->name }}" required><br><br>
    <input type="email" name="email" value="{{ $user->email }}" required><br><br>
    <button type="submit">Обновить</button>
</form>