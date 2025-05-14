<?php

namespace App\Http\Requests\jadwalPermission;

use Illuminate\Foundation\Http\FormRequest;

class JadwalPermissionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'role_selection' => 'required|string',
            'pms_country_id' => 'required|integer',
            'client_id' => 'required|integer',
            'department_id' => 'nullable|integer',
            'level' => 'required|integer',
            'hierarchy_levels' => 'required|array',
            'hierarchy_levels.*' => 'integer',
            'ad_month' => 'required|integer|between:1,12',
            'ad_year' => 'required|integer|digits:4',
            'jadwal_permission' => 'required|integer',
            'reason' => 'nullable|string|required_if:jadwal_permission,2',
            'duplicate_id' => 'nullable|integer|exists:jadwal_permissions,id',
        ];
    }

    public function messages()
    {
        return [
            'role_selection.required' => 'Please select a valid role.',
            'pms_country_id.required' => 'Please select a valid country.',
            'client_id.required' => 'Please select a valid client.',
            'department_id.integer' => 'Please select a valid department.',
            'level.required' => 'Please select a valid level.',
            'hierarchy_levels.required' => 'Please select hierarchy levels.',
            'hierarchy_levels.*.integer' => 'Invalid hierarchy level ID.',
            'ad_month.required' => 'Please select a valid month.',
            'ad_month.between' => 'Month must be between 1 and 12.',
            'ad_year.required' => 'Please select a valid year.',
            'ad_year.digits' => 'Year must be a 4-digit number.',
            'jadwal_permission.required' => 'Please select a valid permission.',
            'reason.required_if' => 'Reason is required.',
            'duplicate_id.exists' => 'The original permission record does not exist.',
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function withValidator($validator):void      
    {
        $validator->after(function ($validator) {
            if ($this->filled('duplicate_id')) {
                $originalPermission = \App\Models\JadwalPermission::find($this->duplicate_id);
                if ($originalPermission && $originalPermission->ad_month == $this->ad_month) {
                    $validator->errors()->add('ad_month', 'The selected month must be different from the original record\'s month.');
                }
            }
        });
    }
}