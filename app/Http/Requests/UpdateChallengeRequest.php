<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateChallengeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'category'    => ['required', 'in:habits,fitness,productivity,reading,savings,other'],
            'difficulty'  => ['required', 'in:easy,medium,hard'],
            'target_days' => ['required', 'integer', 'min:1', 'max:365'],
            'start_date'  => ['required', 'date'],
            'is_completed'=> ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'El título es obligatorio.',
            'category.required'    => 'Selecciona una categoría.',
            'difficulty.required'  => 'Selecciona un nivel de dificultad.',
            'target_days.required' => 'Define los días objetivo.',
            'start_date.required'  => 'La fecha de inicio es obligatoria.',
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