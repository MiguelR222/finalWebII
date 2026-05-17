<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreProgressEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('completed')) {
            $this->merge([
                'completed' => filter_var($this->input('completed'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
                    ?? (bool) (int) $this->input('completed'),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'notes'     => ['nullable', 'string', 'max:500'],
            'completed' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'completed.required' => 'Indica si completaste el reto hoy.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        if ($this->expectsJson()) {
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'data' => [
                    'errors' => $validator->errors(),
                ],
            ], 422));
        }

        parent::failedValidation($validator);
    }
}