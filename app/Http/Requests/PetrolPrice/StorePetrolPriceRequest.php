<?php

namespace App\Http\Requests\PetrolPrice;

use Illuminate\Foundation\Http\FormRequest;

class StorePetrolPriceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'price' => 'required|array',
            'price.*' => ['nullable', 'numeric', 'min:0', 'max:999'],
        ];
    }

    public function messages()
    {
        return [
            'price.*.numeric' => 'Price must be a valid number.',
            'price.*.min' => 'Negative values are not allowed.',
            'price.*.max' => 'Price must be a maximum of 3 digits.',
        ];
    }
}
