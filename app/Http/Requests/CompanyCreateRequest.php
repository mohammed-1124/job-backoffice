<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyCreateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:255|unique:companies,name',
            'address'  => 'required|string|max:255',
            'industry' => 'required|string|max:255', 
            'website' => 'nullable|string|max:255|url',

            //owner detail
            'owner_name'     => 'required|string|max:255',
            'owner_email'    => 'required|email|unique:users,email',
            'owner_password' => 'required|min:8|string',
            
        ];
    }
    public function messages(): array
{
    return [
        'name.required'     => 'The company name is required.',
        'name.string'       => 'The company name must be a valid string.',
        'name.max'          => 'The company name may not be greater than 255 characters.',
        'name.unique'       => 'This company name has already been registered.',
        
        'address.required'  => 'Please provide the company address.',
        'address.max'       => 'The address is too long (maximum 255 characters).',
        'address.string'       => 'The company address must be a valid string.',

        'industry.required' => 'The industry field is required to categorize the company.',
        'industry.max'       => 'The industry is too long (maximum 255 characters).',
        'industry.string'       => 'The company industry must be a valid string.',
        
        'website.url'       => 'The website format is invalid. It must start with http:// or https://.',
        'website.max'       => 'The website URL is too long.',
        'website.string'       => 'The company website must be a valid string.',

        'owner_name.required'     => 'The owner name  is required.',
        'owner_name.max'          => 'The owner name must t lees than 255  characters.',
        'owner_name.string'       => 'The owner name must be a string',
        
        'owner_email.required' => 'The owner email is required.',
        'owner_email.unique'   => 'The owner email has already token.',
        'owner_email.email'    => 'The owner email must be a valid email format.',

        'owner_password.required' => 'The owner password is required.',
        
        'owner_password.min'      => 'The owner password must be at least 8 characters.',
    ];
}
}
