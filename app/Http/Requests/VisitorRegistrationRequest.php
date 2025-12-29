<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VisitorRegistrationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'formData.name' => 'required|string|min:3|max:200',
            'formData.email' => 'required|email:rfc,dns|max:100',
            'formData.country_code' => 'required',
            'formData.phone_number' => [
                'required',
                'numeric',
                'digits_between:7,13',
                    Rule::unique('visitors', 'phone')
                    ->where(fn ($query) => $query->where('country_code', $this->formData['country_code']))
                    ->ignore(optional($this->route('visitor'))->id),
            ],
            'formData.entered_captcha' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'formData.name.required' => 'Full name is required.',
            'formData.name.string' => 'Full name must be a valid text.',
            'formData.name.min' => 'Full name must be at least 3 characters long.',
            'formData.name.max' => 'Full name must not exceed 200 characters.',

            'formData.email.required' => 'Email address is required.',
            'formData.email.email' => 'Please enter a valid email address.',
            'formData.email.max' => 'Email address must not exceed 100 characters.',

            'formData.country_code.required' => 'Country code is required.',

            'formData.phone_number.required' => 'Phone number is required.',
            'formData.phone_number.numeric' => 'Phone number must contain only numbers.',
            'formData.phone_number.digits_between' => 'Phone number must be between 7 and 13 digits.',
            'formData.phone_number.unique' => 'This phone number is already registered.',

            'formData.entered_captcha.required' => 'Captcha verification is required.',
        ];
    }
}
