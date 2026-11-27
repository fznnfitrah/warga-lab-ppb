<?php

namespace App\Http\Requests\Application;

use App\Enums\AdminStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifyApplicationAdminRequest extends FormRequest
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
            'admin_status' => ['required', Rule::enum(AdminStatus::class)],
            'admin_notes' => ['nullable', 'string'],
        ];
    }
}
