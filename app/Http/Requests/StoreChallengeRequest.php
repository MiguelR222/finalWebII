<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreChallengeRequest extends FormRequest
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
            'start_date'  => ['required', 'date', 'after_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'El título es obligatorio.',
            'title.max'            => 'El título no puede superar 255 caracteres.',
            'category.required'    => 'Selecciona una categoría.',
            'category.in'          => 'La categoría seleccionada no es válida.',
            'difficulty.required'  => 'Selecciona un nivel de dificultad.',
            'target_days.required' => 'Define los días objetivo.',
            'target_days.min'      => 'El mínimo es 1 día.',
            'target_days.max'      => 'El máximo es 365 días.',
            'start_date.required'  => 'La fecha de inicio es obligatoria.',
            'start_date.after_or_equal' => 'La fecha de inicio no puede ser en el pasado.',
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