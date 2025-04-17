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
            'price.*' => ['nullable', 'numeric', 'regex:/^\d{1,3}$/'],
        ];
    }

    public function messages()
    {
        return [
            'price.*.regex' => 'Price max 3 digits only.'
        ];
    }
}
