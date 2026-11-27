<?php

namespace App\Http\Requests\TeachingClass;

use Illuminate\Foundation\Http\FormRequest;

class SelectTeachingClassRequest extends FormRequest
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
            'application_id' => ['required', 'exists:applications,id'],
        ];
    }
}
