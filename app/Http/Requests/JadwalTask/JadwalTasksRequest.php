<?php

namespace App\Http\Requests\JadwalTask;

use Illuminate\Foundation\Http\FormRequest;

class JadwalTasksRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'heading' => 'required',
            'work_type' => 'required',
            'level_task' => 'required',
            'meeting_type' => 'required_if:level_task,1',
            'pms_country_id' => 'required_if:level_task,1',
            'client_id' => 'required_if:level_task,1',
            'department_id' => 'required_if:level_task,1',
            'level' => 'required_if:level_task,1',
            'work_time' => 'required',
            'reply_option' => 'required',
            'target' => 'required_unless:reply_option,3|integer|nullable',
            'travel_expenses' => 'required',
            'numbering_formula' => 'required',
            'duration' => 'required',
            'point_settings' => 'required|array',
            'point_settings.*.start' => 'required',
            'point_settings.*.end' => 'required',
            'point_settings.*.number_obtain' => 'required',
            'point_settings.*.status' => 'required',
            'selected_question' => 'nullable|array',
            'selected_question.*' => 'exists:jadwal_questions,id',
        ];
    }

    /**
     * Custom error messages (optional).
     */
    public function messages(): array
    {
        return [
            'heading.required' => 'The heading field is required.',
            'work_type.required' => 'The type of work field is required.',
            'meeting_type.required_if' => 'The meeting type field is required.',
            'depart_meeting.required_if' => 'The department meeting field is required.',
            'client.required' => 'The client field is required.',
            'level.required' => 'The level field is required.',
            'work_time.required' => 'The time of work field is required.',
            'reply_option.required' => 'The reply option field is required.',
            'target.required_unless' => 'The target field is required.',
            'travel_expenses.required' => 'The travel expenses field is required.',
            'numbering_formula.required' => 'The numbering formula field is required.',
            'duration.required' => 'The duration field is required.',
            'point_settings.required' => 'At least one point setting is required.',
            'point_settings.*.start.required' => 'The start field is required for all point settings.',
            'point_settings.*.end.required' => 'The end field is required for all point settings.',
            'point_settings.*.number_obtain.required' => 'The number field is required for all point settings.',
            'point_settings.*.status.required' => 'The status field is required for all point settings.',
        ];
    }
}
