<?php

namespace App\Http\Requests\Roles;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoleRequest extends FormRequest
{

    public function authorize()
    {
        return true; // yeh true hona chahiye agar aap chahte ho koi bhi is request ko use kar sake
    }

    public function rules()
    {
        return [
            'permission' => ['required', 'array'],
        ];
    }

    public function messages()
    {
        return [
            'permission.required' => 'Minimum One permission Required.',
            'permission.array' => 'Permission  format Not Set.',
        ];
    }
}
