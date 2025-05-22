<?php

namespace App\Http\Requests\jadwalPermission;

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
            'ad_month.valid_month' => 'Select the valid month.',
            'ad_month.valid_month_next' => 'Select the valid month.',
            'ad_year.required' => 'Please select a valid year.',
            'ad_year.digits' => 'Year must be a 4-digit number.',
            'jadwal_permission.required' => 'Please select a valid permission.',
            'reason.required_if' => 'Reason is required.',
            'duplicate_id.exists' => 'The original permission record does not exist.',
            'ad_month.different' => 'The selected month must be different from the original record\'s month.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $currentYear = now()->year; // e.g., 2025
            $currentMonth = now()->month; // e.g., 5 (May)
            $adYear = $this->input('ad_year');
            $adMonth = $this->input('ad_month');
            $duplicateId = $this->input('duplicate_id');

            // Default minimum month for create form
            $minMonth = $currentMonth;

            // If duplicate_id exists, use original record's month
            if ($duplicateId) {
                $originalPermission = JadwalPermission::find($duplicateId);
                if ($originalPermission) {
                    $minMonth = $originalPermission->ad_month;

                    // Ensure duplicated month is different
                    if ($originalPermission->ad_month == $adMonth) {
                        $validator->errors()->add('ad_month', 'The selected month must be different from the original record\'s month.');
                    }

                    // Block months before original month for next year
                    if ($adYear != $currentYear && $adMonth < $originalPermission->ad_month) {
                        $validator->errors()->add('ad_month', 'Select the valid month.');
                    }
                }
            }

            // Validate month for current year
            if ($adYear == $currentYear && $adMonth < $minMonth) {
                $validator->errors()->add('ad_month', 'Select the valid month.');
            }
        });
    }
}