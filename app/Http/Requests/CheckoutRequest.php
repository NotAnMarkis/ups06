<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class CheckoutRequest extends FormRequest
{
    public function authorize() {
        return auth()->check();
    }

    public function rules() {
        return [
            'takeVariant' => ['required', 'in:selfcarry,delivery'],
        ];
    }

    public function withValidator(Validator $validator): void {
        $validator->after(function (Validator $validator) {
            if ($this->input('takeVariant') === 'delivery') {
                $user = $this->user();
                if (blank($user?->address)) {
                    $validator->errors()->add('takeVariant', 'Для доставки укажите адрес в профиле.');
                }
                if (blank($user?->phone)) {
                    $validator->errors()->add('takeVariant', 'Для доставки укажите номер телефона в профиле.');
                }
            }
        });
    }
}
