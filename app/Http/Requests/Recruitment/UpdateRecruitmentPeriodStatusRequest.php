<?php

namespace App\Http\Requests\Recruitment;

use App\Enums\RecruitmentPeriodStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRecruitmentPeriodStatusRequest extends FormRequest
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
            'status' => ['required', Rule::enum(RecruitmentPeriodStatus::class)],
        ];
    }
}
