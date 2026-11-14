<?php

namespace App\Http\Requests;

use App\Enums\ExceptionSeverity;
use App\Enums\ExceptionStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExceptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['nullable', Rule::enum(ExceptionStatus::class)],
            'severity' => ['nullable', Rule::enum(ExceptionSeverity::class)],
            'notes' => ['nullable', 'string', 'max:2000'],
            'resolved_at' => ['nullable', 'date'],
        ];
    }
}
