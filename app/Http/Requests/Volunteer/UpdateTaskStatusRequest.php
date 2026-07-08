<?php

namespace App\Http\Requests\Volunteer;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->volunteer;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', 'in:in_progress,completed'],
            'hours_logged' => ['required_if:status,completed', 'numeric', 'min:0', 'max:100'],
            'feedback' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
