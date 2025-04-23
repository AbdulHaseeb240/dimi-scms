<?php

namespace App\Http\Requests\Menu;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMenuRules extends FormRequest
{
    public function authorize()
    {
        return true; // yeh true hona chahiye agar aap chahte ho koi bhi is request ko use kar sake
    }

    public function rules()
    {
        return [
            'title' => ['required', 'max:100', 'unique:menus,title'],
            'route' => [
                Rule::requiredIf(function () {
                    $parent = request('parent_id');
                    return !is_null($parent) && $parent != 0;
                })
            ],
            'permission_name' => ['required'],
            'parent_id' => ['nullable', 'exists:menus,id'],
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Menu title is required.',
            'title.max' => 'Menu title may not be greater than 100 characters.',
            'title.unique' => 'This menu title already exists.',

            'url.required' => 'URL is required.',
            'permission_name.required' => 'Permission name is required.',
            'parent_id.exists' => 'Selected parent menu does not exist.',
        ];
    }

}
