<?php

namespace App\Http\Requests\Application;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreApplicationRequest extends FormRequest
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
            'nim' => [
                'required',
                'string',
                'max:30',
                Rule::unique('applications', 'nim')->where(
                    fn ($query) => $query->where('recruitment_period_id', $periodId)
                ),
            ],
            'angkatan' => ['required', 'integer', 'min:2000', 'max:2100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'portfolio_or_link' => ['nullable', 'url', 'max:255'],
            'motivation' => ['nullable', 'string'],
        ];
    }
}
