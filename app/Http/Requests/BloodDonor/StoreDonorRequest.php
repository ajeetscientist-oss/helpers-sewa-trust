<?php

namespace App\Http\Requests\BloodDonor;

use App\Enums\BloodGroup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreDonorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'blood_group' => ['required', new Enum(BloodGroup::class)],
            'date_of_birth' => ['required', 'date', 'before:-18 years'],
            'weight' => ['nullable', 'numeric', 'min:45'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:10'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
        ];
    }

    public function messages(): array
    {
        return [
            'blood_group.required' => 'रक्त समूह चुनना आवश्यक है।',
            'date_of_birth.required' => 'जन्म तिथि आवश्यक है।',
            'date_of_birth.before' => 'रक्तदान के लिए आपकी आयु 18 वर्ष से अधिक होनी चाहिए।',
            'weight.min' => 'रक्तदान के लिए वजन कम से कम 45 kg होना चाहिए।',
            'city.required' => 'शहर का नाम आवश्यक है।',
            'district.required' => 'जिला आवश्यक है।',
            'state.required' => 'राज्य आवश्यक है।',
        ];
    }
}
