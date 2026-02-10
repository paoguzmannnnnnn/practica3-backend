<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PatchUserRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'lastname' => 'sometimes|string|max:255',
            'username' => 'sometimes|string|max:255|unique:users,username,' . $this->route('id'),
            'email' => 'sometimes|email|unique:users,email,' . $this->route('id'),
            'dui' => 'sometimes|regex:/^\d{8}-\d$/|unique:users,dui,' . $this->route('id'),
            'phone_number' => 'sometimes|string',
            'birth_date' => 'sometimes|date|before:today',
            'hiring_date' => 'sometimes|date',
        ];
    }
}
