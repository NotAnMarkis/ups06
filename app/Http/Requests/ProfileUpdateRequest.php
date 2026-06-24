<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'surname' => ['required', 'string', 'max:55'],
            'name' => ['required', 'string', 'max:30'],
            'patronymic' => ['nullable', 'string', 'max:55'],
            'email' => [
                'nullable',
                'string',
                'lowercase',
                'email',
                'max:100',
                Rule::unique('user', 'email')->ignore($this->user()->getKey(), 'userID'),
            ],
            'phone' => ['nullable', 'string', 'digits:12'],
            'address' => ['nullable', 'string', 'max:150'],
        ];
    }
}
