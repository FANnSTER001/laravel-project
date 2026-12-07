<h1>Список пользователей</h1>
<a href="{{ route('users.create') }}">Создать нового</a>
<ul>
    @foreach ($users as $user)
        <li>
            {{ $user->name }} ({{ $user->email }})
            <a href="{{ route('users.edit', $user) }}">Редактировать</a>
            <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Удалить</button>
            </form>
        </li>
    @endforeach
</ul>
{{ $users->links() }}