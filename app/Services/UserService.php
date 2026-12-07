<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class UserService
{
    /**
     * Создание пользователя.
     */
    public function store(array $data): User
    {
        return User::create($data);
    }

    /**
     * Получение списка записей с пагинацией.
     * 
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        // Если у тебя в БД есть поле 'role', можешь добавить ->where('role', 'student')
        return User::paginate($perPage);
    }

    /**
     * Поиск записи по ID (fail-safe).
     * 
     * @param int $id
     * @return User
     */
    public function getById(int $id): User
    {
        return User::findOrFail($id);
    }

    /**
     * Обновление учетной записи.
     * 
     * @param User $user
     * @param array $data
     * @return bool
     */
    public function update(User $user, array $data): bool
    {
        return $user->update($data);
    }

    /**
     * Удаление учетной записи.
     * 
     * @param User $user
     * @return bool
     */
    public function delete(User $user): bool
    {
        return $user->delete();
    }
}