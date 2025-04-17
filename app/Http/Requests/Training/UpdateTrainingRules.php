<?php

namespace App\Http\Requests\Training;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\AlphaSpaceUnicode;

class UpdateTrainingRules extends FormRequest
{
    public function authorize()
    {
        return true; // yeh true hona chahiye agar aap chahte ho koi bhi is request ko use kar sake
    }

    public function rules()
    {
        return [
            'title' => ['required'],
            'link' => ['required'],
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Title name dena zaroori hai.',
            'title.max' => 'Title name 100 characters se zyada nahi ho sakta.',
            'title.unique' => 'Title Name Already Addes',
            'link.required' => 'Minimum One link Required.',
        ];
    }
}
