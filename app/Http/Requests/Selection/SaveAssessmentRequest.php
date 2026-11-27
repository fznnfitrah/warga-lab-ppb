<?php

namespace App\Http\Requests\Selection;

use App\Enums\AssessmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveAssessmentRequest extends FormRequest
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
        return [
            'attended_all_tests' => ['nullable', 'boolean'],
            'technical_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'teaching_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'interview_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'final_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'final_status' => ['required', Rule::enum(AssessmentStatus::class)],
            'evaluator_notes' => ['nullable', 'string'],
        ];
    }
}
