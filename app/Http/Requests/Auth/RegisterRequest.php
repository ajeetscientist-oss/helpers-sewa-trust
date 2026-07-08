<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:15', 'unique:users'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
            'register_as' => ['required', 'string', 'in:member,blood_donor,volunteer'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'पहला नाम आवश्यक है।',
            'last_name.required' => 'अंतिम नाम आवश्यक है।',
            'email.required' => 'ईमेल आवश्यक है।',
            'email.unique' => 'यह ईमेल पहले से पंजीकृत है।',
            'phone.unique' => 'यह फ़ोन नंबर पहले से पंजीकृत है।',
            'password.required' => 'पासवर्ड आवश्यक है।',
            'password.confirmed' => 'पासवर्ड मेल नहीं खा रहा है।',
            'password.min' => 'पासवर्ड कम से कम 8 अक्षरों का होना चाहिए।',
        ];
    }
}
