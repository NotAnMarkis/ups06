<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool {
        return auth()->check();
    }

    public function rules(): array {
        return [
            'goodID' => ['required', 'integer', 'exists:goods,goodID'],
            'amount' => ['required', 'integer', 'min:1'],
        ];
    }
}
