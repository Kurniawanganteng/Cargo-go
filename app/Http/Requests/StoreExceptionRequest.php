<?php

namespace App\Http\Requests;

use App\Enums\ExceptionSeverity;
use App\Enums\ExceptionStatus;
use App\Enums\ExceptionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExceptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(ExceptionType::class)],
            'severity' => ['required', Rule::enum(ExceptionSeverity::class)],
            'status' => ['nullable', Rule::enum(ExceptionStatus::class)],
            'notes' => ['nullable', 'string', 'max:2000'],
            'detected_at' => ['nullable', 'date'],
        ];
    }
}
