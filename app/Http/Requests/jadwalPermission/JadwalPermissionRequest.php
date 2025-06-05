<?php

namespace App\Http\Requests\JadwalPermission;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\JadwalPermission;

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
            'ad_month.valid_month' => 'Select a valid month.',
            'ad_month.valid_month_next' => 'Select a valid month.',
            'ad_year.required' => 'Please select a valid year.',
            'ad_year.digits' => 'Year must be a 4-digit number.',
            'jadwal_permission.required' => 'Please select a valid permission.',
            'reason.required_if' => 'Reason is required.',
            'duplicate_id.exists' => 'The original permission record does not exist.',
            'ad_month.different' => 'The selected month must be different from the original record\'s month.',
            'ad_month.taken' => 'This month and year combination with these details is already taken. Please change the details.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $currentYear = now()->year;
            $currentMonth = now()->month;
            $adYear = $this->input('ad_year');
            $adMonth = $this->input('ad_month');
            $duplicateId = $this->input('duplicate_id');

            $minMonth = $currentMonth;

            // Check if the combination of all fields already exists
            if ($adMonth && $adYear) {
                $query = JadwalPermission::where('ad_month', $adMonth)
                    ->where('ad_year', $adYear)
                    ->where('role_selection', $this->input('role_selection'))
                    ->where('pms_country_id', $this->input('pms_country_id'))
                    ->where('client_id', $this->input('client_id'))
                    ->whereRaw('COALESCE(department_id, 0) = ?', [$this->input('department_id') ?? 0])
                    ->where('level', $this->input('level'))
                    ->whereRaw('JSON_CONTAINS(hierarchy_levels, ?)', [json_encode($this->input('hierarchy_levels'))]);

                if ($duplicateId) {
                    $query->where('id', '!=', $duplicateId);
                }

                if ($query->exists()) {
                    $validator->errors()->add('ad_month', 'This month and year combination with these details is already taken. Please change the details.');
                }
            }

            if ($duplicateId) {
                $originalPermission = JadwalPermission::find($duplicateId);
                if ($originalPermission) {
                    $minMonth = $originalPermission->ad_month;

                    if ($adYear == $originalPermission->ad_year && $originalPermission->ad_month == $adMonth) {
                        $validator->errors()->add('ad_month', 'The selected month must be different from the original record\'s month.');
                    }

                    // Block months before original month for next year
                    if ($adYear != $currentYear && $adMonth < $originalPermission->ad_month) {
                        $validator->errors()->add('ad_month', 'Select a valid month.');
                    }
                }
            }
            if ($adYear == $currentYear && $adMonth < $minMonth) {
                $validator->errors()->add('ad_month', 'Select a valid month.');
            }
        });
    }
}