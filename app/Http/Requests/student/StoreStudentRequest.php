<?php

namespace App\Http\Requests\student;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "firstName" => "required|string|max:255",
            "lastName"  => "required|string|max:255",
            "middleName" => "required|string|max:255",
            "email" => "required|string|email:rfc,dns|max:255|unique:students",
            "phone" => "required|string|max:20",
            "birthDate" => "required|date|before:today",
            "isActive" => "required|boolean",
            "group_id" => "required|exists:groups,id",
        ];
    }

    public function messages():array
    {
        return [
            'email.unique' => "Email already exists",
            'birthDate.before' => "Birth date must be before today",
        ];
    }
}
