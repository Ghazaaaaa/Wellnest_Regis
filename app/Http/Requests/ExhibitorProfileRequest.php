<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExhibitorProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    // public function authorize()
    // {
    //     return false;
    // }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'country_phone_code_id' => 'required|integer',
            'phone' => 'required|numeric|digits_between:9,13',
            'company_name' => 'required|string',
            'company_business_sector' => 'nullable|integer',
            'company_website' => 'nullable|string',
            'company_address' => 'nullable|string',
            'country_id' => 'required|integer',
            'state_id' => 'nullable|integer',
            'city_id' => 'nullable|integer',
            'company_social_media' => 'nullable|string',
            'business_card' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:3072', // max 3MB
            'product_catalog' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:3072', // max 3MB
        ];
    }
    public function messages()
    {
        return [
            'phone.required' => 'Phone number is required!',
            'phone.digits_between' => 'The phone number must be between 9 and 13 digits!',
            'country_phone_code_id.required' => 'Country phone code is required!',
            'country_phone_code_id.integer' => 'The country phone code must be a valid numeric value!',
            'country_id.required' => 'Country is Required!',
            'country_id.integer' => 'The country must be a valid numeric value!',
            'city_id.integer' => 'The city must be a valid numeric value!',
            'company_name.required' => 'Company name is required!',
            'business_card.file' => 'The business card must be a valid file!',
            'business_card.max' => 'The business card file size must not exceed 3MB!',
            'business_card.mimes' => 'The business card must be a valid file!',
            'product_catalog.file' => 'The product catalog must be a valid file!',
            'product_catalog.max' => 'The product catalog file size must not exceed 3MB!',
            'product_catalog.mimes' => 'The product catalog must be a valid file!',
        ];
    }



}
