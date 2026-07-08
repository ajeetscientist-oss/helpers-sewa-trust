<?php

namespace App\Http\Requests\Donation;

use Illuminate\Foundation\Http\FormRequest;

class StoreDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'min:100'],
            'campaign_id' => ['nullable', 'exists:campaigns,id'],
            'is_anonymous' => ['boolean'],
            'donor_name' => ['required_if:is_anonymous,false', 'nullable', 'string', 'max:255'],
            'donor_email' => ['nullable', 'email', 'max:255'],
            'donor_phone' => ['nullable', 'string', 'max:15'],
            'donor_pan' => ['nullable', 'string', 'size:10', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.min' => 'न्यूनतम दान राशि ₹100 होनी चाहिए। (Minimum donation amount is ₹100)',
            'donor_name.required_if' => 'दानकर्ता का नाम आवश्यक है। (Donor name is required)',
            'donor_pan.regex' => 'कृपया सही पैन कार्ड नंबर दर्ज करें। (Please enter a valid PAN card number)',
        ];
    }
}
