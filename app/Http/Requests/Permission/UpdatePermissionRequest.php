<?php

namespace App\Http\Requests\Permission;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\AlphaSpaceUnicode;

class UpdatePermissionRequest extends FormRequest
{

    public function authorize()
    {
        return true; // yeh true hona chahiye agar aap chahte ho koi bhi is request ko use kar sake
    }

    public function rules()
    {
        return [
            'name' => ['required', 'max:100'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Permission Name Required.',
            'name.max' => 'Permission Name Max 100 characters ',
            'name.unique' => 'Permission Name Already Addes',
        ];
    }
}
