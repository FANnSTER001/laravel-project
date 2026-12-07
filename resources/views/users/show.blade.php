<h1>Пользователь: {{ $user->name }}</h1>
<p>Email: {{ $user->email }}</p>
<a href="{{ route('users.index') }}">Назад к списку</a>