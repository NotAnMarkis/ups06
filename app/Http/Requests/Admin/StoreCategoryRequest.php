<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array {
        return [
            'name' => ['required', 'string', 'max:100'],
            'attributes' => ['nullable', 'array'],
            'attributes.*.identifier' => ['nullable', 'string', 'max:50'],
            'attributes.*.existingID' => ['nullable', 'integer'],
            'attributes.*.name' => ['nullable', 'string', 'max:50'],
            'attributes.*.type' => ['nullable', Rule::in(['string', 'number', 'float', 'boolean', 'list'])],
            'attributes.*.list' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator($validator): void {
        $validator->after(function ($validator) {
            foreach ((array) $this->input('attributes', []) as $i => $row) {
                $name = trim((string) ($row['name'] ?? ''));
                $existing = trim((string) ($row['existingID'] ?? ''));
                if ($name === '' && $existing === '') {
                    continue;
                }
                if ($existing === '') {
                    if ($name === '') {
                        $validator->errors()->add("attributes.$i.name", 'Укажите название атрибута.');
                    }
                    $type = $row['type'] ?? null;
                    if (!in_array($type, ['string', 'number', 'float', 'boolean', 'list'], true)) {
                        $validator->errors()->add("attributes.$i.type", 'Выберите тип атрибута.');
                    }
                    if (($type ?? null) === 'list' && trim((string) ($row['list'] ?? '')) === '') {
                        $validator->errors()->add("attributes.$i.list", 'Укажите значения списка через запятую.');
                    }
                }
            }
        });
    }
}
