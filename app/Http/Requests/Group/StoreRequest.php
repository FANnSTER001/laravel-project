<?php

namespace App\Http\Requests\Group;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', 'unique:groups,name'],
            'course' => ['required', 'integer', 'min:1'],
            'specialty' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Название группы обязательно.',
            'name.unique' => 'Группа с таким названием уже существует.',
            'name.max' => 'Название группы не должно превышать 50 символов.',
            'course.required' => 'Курс обязателен.',
            'course.integer' => 'Курс должен быть числом.',
            'specialty.required' => 'Специальность обязательна.',
        ];
    }
}