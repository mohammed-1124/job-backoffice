<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobVacancyCreateRequest extends FormRequest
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
            'title'     => 'required|string|max:255|unique:job_vacancies,title',
            'location'  => 'required|string|max:255',
            'salary' => 'required|numeric|min:0', 
            'type' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'jobCategoryId' => 'required|string|max:255',

            //company detail
            'companyId'  => 'required|string|max:255',
          
        ];
    }
    public function messages(): array
{
    return [
        'title.required'     => 'The job title is required.',
        'title.string'       => 'The job title must be a valid string.',
        'title.max'          => 'The job title may not be greater than 255 characters.',
        'title.unique'       => 'This job title has already been registered.',
        
        'location.required'  => 'Please provide the company location.',
        'location.max'       => 'The location is too long (maximum 255 characters).',
        'location.string'       => 'The company location must be a valid string.',

        'salary.required' => 'The salary field is required to categorize the company.',
        'salary.min'       => 'The salary must be at least 0.',
        'salary.numeric'       => 'The job salary must be number.',
        
        'type.required'       => 'The job type is required.',
        'type.max'       => 'The job type must be less than 255 characters.',
        'type.string'       => 'The company type must be a valid string.',

        'description.required'     => 'The job description is required.',
        'description.max'          => 'The job description must t lees than 255  characters.',
        'description.string'       => 'The job description must be a string',
        
        'jobCategoryId.required' => 'The job category is required.',
        'jobCategoryId.max'   => 'The job category must t lees than 255  characters.',
        'jobCategoryId.string'    => 'The job category must be a string.',

        'companyId.required' => 'The company is required.',
        'companyId.max'      => 'The company must t lees than 255  characters',
         'companyId.string'    => 'The company must be a string.',
    ];
}
}
