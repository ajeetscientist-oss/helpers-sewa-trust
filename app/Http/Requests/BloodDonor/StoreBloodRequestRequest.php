<?php

namespace App\Http\Requests\BloodDonor;

use App\Enums\BloodGroup;
use App\Enums\Urgency;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreBloodRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_name' => ['required', 'string', 'max:255'],
            'blood_group' => ['required', new Enum(BloodGroup::class)],
            'units_required' => ['required', 'integer', 'min:1', 'max:10'],
            'urgency' => ['required', new Enum(Urgency::class)],
            'hospital_name' => ['required', 'string', 'max:255'],
            'hospital_address' => ['nullable', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:15'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'required_by' => ['nullable', 'date', 'after:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'patient_name.required' => 'मरीज़ का नाम आवश्यक है।',
            'blood_group.required' => 'रक्त समूह चुनना आवश्यक है।',
            'units_required.required' => 'आवश्यक यूनिट की संख्या भरें।',
            'units_required.min' => 'कम से कम 1 यूनिट का अनुरोध करें।',
            'hospital_name.required' => 'अस्पताल का नाम आवश्यक है।',
            'city.required' => 'शहर का नाम आवश्यक है।',
            'contact_name.required' => 'संपर्क व्यक्ति का नाम आवश्यक है।',
            'contact_phone.required' => 'संपर्क फ़ोन नंबर आवश्यक है।',
        ];
    }
}
