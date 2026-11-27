<?php

namespace App\Http\Requests\Selection;

use App\Enums\AcceptanceConfirmation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ConfirmAcceptanceRequest extends FormRequest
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
            'acceptance_confirmation' => [
                'required',
                Rule::enum(AcceptanceConfirmation::class),
                Rule::notIn([AcceptanceConfirmation::Pending->value]),
            ],
        ];
    }
}
