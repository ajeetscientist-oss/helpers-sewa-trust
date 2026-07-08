<?php

namespace App\Http\Requests\Volunteer;

use App\Enums\VolunteerAvailability;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreVolunteerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'skills' => ['nullable', 'array'],
            'skills.*' => ['string', 'max:50'],
            'availability' => ['required', new Enum(VolunteerAvailability::class)],
            'bio' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
