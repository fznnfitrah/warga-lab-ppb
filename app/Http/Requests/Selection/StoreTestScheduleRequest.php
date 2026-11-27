<?php

namespace App\Http\Requests\Selection;

use Illuminate\Foundation\Http\FormRequest;

class StoreTestScheduleRequest extends FormRequest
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
            'recruitment_period_id' => ['required', 'exists:recruitment_periods,id'],
            'title' => ['required', 'string', 'max:255'],
            'scheduled_at' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'instructions' => ['nullable', 'string'],
        ];
    }
}
