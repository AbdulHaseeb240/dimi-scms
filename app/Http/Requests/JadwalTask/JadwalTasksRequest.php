<?php

namespace App\Http\Requests\JadwalTask;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JadwalTasksRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'heading' => 'required|string|max:255',
            'work_type' => 'required',
            'level_task' => 'required',
            'meeting_type' => 'required_if:level_task,1',
            'pms_country_id' => 'required_if:level_task,1',
            'client_id' => 'required_if:level_task,1',
            'department_id' => [
                'nullable',
                Rule::requiredIf(function () {
                    return $this->level_task === '1' && $this->meeting_type === '1';
                }),
            ],
            'department_id.*' => [
                'nullable',
                Rule::requiredIf(function () {
                    return $this->level_task === '1' && $this->meeting_type === '2';
                }),
            ],
            'level' => 'required_if:level_task,1',
            'work_time' => 'required',
            'reply_option' => 'required',
            'target' => 'required_unless:reply_option,3|integer|nullable',
            'travel_expenses' => 'required',
            'numbering_formula' => 'required',
            'duration' => 'required',
            'point_settings' => 'nullable|array',
            'point_settings.*.start' => 'nullable|string|max:255',
            'point_settings.*.end' => 'nullable|string|max:255',
            'point_settings.*.number_obtain' => 'nullable|string|max:255',
            'point_settings.*.status' => 'nullable',
            'selected_question' => 'nullable|array',
            'selected_question.*' => 'exists:jadwal_questions,id',
        ];
    }

    public function messages(): array
    {
        return [
            'heading.required' => 'The heading field is required.',
            'work_type.required' => 'The work type field is required.',
            'level_task.required' => 'The task level field is required.',
            'meeting_type.required_if' => 'The meeting type is required.',
            'pms_country_id.required_if' => 'The country is required.',
            'client_id.required_if' => 'The client is required.',
            'department_id.required_if' => 'The department is required.',
            'department_id.*.required_if' => 'At least one department is required.',
            'level.required_if' => 'The level is required.',
            'work_time.required' => 'The work time field is required.',
            'reply_option.required' => 'The reply option field is required.',
            'target.required_unless' => 'The target field is required.',
            'travel_expenses.required' => 'The travel expenses field is required.',
            'numbering_formula.required' => 'The numbering formula field is required.',
            'duration.required' => 'The duration field is required.',
            'point_settings.*.start.required' => 'The start field is required.',
            'point_settings.*.end.required' => 'The end field is required.',
            'point_settings.*.number_obtain.required' => 'The number obtained field is required.',
            'point_settings.*.status.required' => 'The status field is required.',
            'selected_question.*.exists' => 'One or more selected questions are invalid.',
        ];
    }
}