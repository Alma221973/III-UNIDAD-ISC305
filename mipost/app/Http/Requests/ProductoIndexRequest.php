<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ProductoIndexRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'fecha_desde' => ['nullable', 'date_format:Y-m-d'],
            'fecha_hasta' => [
                'nullable', 'date_format:Y-m-d',
                ...($this->filled('fecha_desde') ? ['after_or_equal:fecha_desde'] : []),
            ],
            'per_page' => ['sometimes', 'integer', 'in:10,15,25,50'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        if ($this->ajax()) {
            throw new HttpResponseException(response()->json(['message' => $validator->errors()->first()], 422));
        }

        parent::failedValidation($validator);
    }

    protected function getRedirectUrl(): string
    {
        return $this->url();
    }
}
