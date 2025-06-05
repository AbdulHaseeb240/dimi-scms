<?php

namespace App\Http\Requests\PetrolPrice;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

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
            'price.*' => ['nullable', 'numeric', 'regex:/^[0-9]{3}$/', 'min:0'],
            'selected_month' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'price.*.regex' => 'Price must be exactly three digits.',
            'price.*.min' => 'Price cannot be negative.',
            'selected_month.required' => 'Selected month is required.',
        ];
    }
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            redirect()->route('petrol-price.create', [
                'selected_month' => $this->input('selected_month')
            ])->withErrors($validator)->withInput()
        );
    }
}
