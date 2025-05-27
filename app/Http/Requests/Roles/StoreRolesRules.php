<?php

namespace App\Http\Requests\Roles;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\AlphaSpaceUnicode;

class StoreRolesRules extends FormRequest
{
    public function authorize()
    {
        return true; // yeh true hona chahiye agar aap chahte ho koi bhi is request ko use kar sake
    }

    public function rules()
    {
        return [
            'role_name' => ['required', 'max:100', 'unique:roles,name'],
            'client_id' => ['required'],
            'department_id' => ['required'],
            'permission' => ['required', 'array'],
        ];
    }

    public function messages()
    {
        return [
            'role_name.required' => 'Role name dena zaroori hai.',
            'role_name.max' => 'Role name 100 characters se zyada nahi ho sakta.',
            'role_name.unique' => 'Role Name Already Addes',
            'permission.required' => 'Minimum One permission Required.',
            'permission.array' => 'Permission  format Not Set.',
            'client_id.required' => 'Client name dena zaroori hai.',
            'department_id.required' => 'Department name dena zaroori hai.',
        ];
    }
}
