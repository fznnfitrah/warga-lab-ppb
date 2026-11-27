<?php

namespace App\Http\Requests\TeachingClass;

use App\Enums\DayOfWeek;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTeachingClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $periodId = $this->input('recruitment_period_id');

        return [
            'recruitment_period_id' => ['required', 'exists:recruitment_periods,id'],
            'course_name' => ['required', 'string', 'max:255'],
            'class_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('teaching_classes', 'class_code')->where(
                    fn ($query) => $query->where('recruitment_period_id', $periodId)
                ),
            ],
            'day_of_week' => ['required', Rule::enum(DayOfWeek::class)],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room' => ['nullable', 'string', 'max:100'],
            'assistant_quota' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
