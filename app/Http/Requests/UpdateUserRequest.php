<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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

         'hiring_date' => 'required|date',
        'dui' => [
            'required',
            'unique:users,dui,' . $this->route('id'),
            'regex:/^\d{8}-\d{1}$/'
        ],
        'phone_number' => 'nullable|string',
        'birth_date' => 'required|date|before:today',
        ];
    }
}
