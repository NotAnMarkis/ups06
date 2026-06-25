<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGoodRequest extends FormRequest
{
    public function authorize(): bool {
        return $this->user()?->isAdmin() ?? false;
    }
    public function rules(): array {
        return [
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'manufactureID' => ['required', 'exists:manufactures,manufactureID'],
            'categoryID' => ['required', 'exists:categories,categoryID'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'onSale' => ['boolean'],
            'mainImage' => ['nullable', 'image', 'max:5120'],
            'secImage' => ['nullable', 'image', 'max:5120'],
            'thirdImage' => ['nullable', 'image', 'max:5120'],
        ];
    }
}
