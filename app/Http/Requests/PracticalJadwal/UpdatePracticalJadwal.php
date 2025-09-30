<?php

namespace App\Http\Requests\PracticalJadwal;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdatePracticalJadwal extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Adjust if authorization logic is needed
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'tasks' => 'required|array',
            'tasks.*.task_id' => 'required|exists:advance_jadwals,id',
            'tasks.*.more_info' => 'nullable|string|max:1000',
            'tasks.*.reply_value' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom error messages for validation.
     */
    public function messages(): array
    {
        return [
            'tasks.*.more_info.max' => 'More info limit is 1000 characters.',
            'tasks.*.reply_value.max' => 'Reply limit is 255 characters.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator)
    {
        $errors = [];
        foreach ($validator->errors()->messages() as $field => $messages) {
            if (preg_match('/tasks\.(\d+)\.(\w+)/', $field, $matches)) {
                $index = $matches[1];
                $fieldName = $matches[2];
                $taskId = $this->tasks[$index]['task_id'] ?? null;
                if ($taskId) {
                    $errors[$taskId][$fieldName] = $messages[0];
                }
            }
        }

        throw new HttpResponseException(
            response()->json(['success' => false, 'errors' => $errors], 422)
        );
    }
}