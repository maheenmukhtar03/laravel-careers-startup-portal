<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

class StartupStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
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
        $verticalConfig = config('constants.vertical');
        $otherVerticalKey = (string) array_search('Other', $verticalConfig);
        $candidateId = Auth::guard('candidate')->user()->id; 

        $rules = [
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:candidate_proposal,email,' . $candidateId . ',candidate_id',
            'phone'                 => 'required|unique:candidate_proposal,phone,'. $candidateId . ',candidate_id',

            'gender'                => 'required|in:' . implode(',', array_keys(config('constants.gender_options'))),
            'level_of_education'    => 'required|in:' . implode(',', array_keys(config('constants.level_of_educations'))),

            'institute_name'        => 'required|array|min:1',
            'institute_name.*'      => 'required|string|max:255',

            'linkedin'              => 'nullable|url|regex:/^https?:\/\/(www\.)?linkedin\.com\/.*$/i',
            'startup_name'          => 'required|unique:candidate_proposal,startup_name,' . $candidateId . ',candidate_id|string|max:255',
            'product_name'          => 'required|unique:candidate_proposal,product_name,' . $candidateId . ',candidate_id|string|max:255',
            'website'               => 'nullable|url',

            'vertical'              => 'required|in:' . implode(',', array_keys($verticalConfig)),
            'other_vertical' => [
                'nullable', // allow it to be null if not required
                'string',
                'max:255',
                Rule::requiredIf(function () use ($otherVerticalKey) {
                    return $this->input('vertical') === $otherVerticalKey;
                }),
            ],
            
            'founding_year'         => 'required|digits:4|integer|min:1900|max:' . date('Y'),

            'current_stage'         => 'required|in:' . implode(',', array_keys(config('constants.stage'))),

            'description'           => 'required|string|max:65000',
            'problem_statement'     => 'required|string|max:65000',
            'solution_description'  => 'required|string|max:65000',

            'revenue'               => 'required|numeric|min:0',

            'declaration'           => 'accepted',
        ];

        return $rules;
    }


    /**
     * Custom message for validation
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'name.required'                     => 'Founder name is required.',
            'name.unique'                       => 'This founder name is already registered.',

            'email.required'                    => 'Founder email is required.',
            'email.email'                       => 'Please enter a valid email address.',
            'email.max'                         => 'Email must not exceed 50 characters.',
            'email.unique'                      => 'This email is already registered.',

            'phone.required'                    => 'Contact number is required.',
            'phone.unique'                      => 'This phone number is already registered.',

            'gender.required'                   => 'Gender is required.',
            'gender.in'                         => 'Selected gender is invalid.',

            'level_of_education.required'       => 'Education level is required.',
            'level_of_education.in'             => 'Selected education level is invalid.',

            'institute_name.required'           => 'At least one institute must be selected.',
            'institute_name.array'              => 'Institute selection must be an array.',
            'institute_name.*.required'         => 'Each selected institute name is required.',
            'institute_name.*.string'           => 'Each institute name must be valid text.',

            'linkedin.url'                      => 'LinkedIn must be a valid URL.',
            'linkedin.regex'                    => 'Please enter a valid LinkedIn profile URL.',

            'startup_name.required'             => 'Startup name is required.',
            'startup_name.string'               => 'Startup name must be text.',
            'startup_name.max'                  => 'Startup name must not exceed 255 characters.',

            'product_name.required'             => 'Product name is required.',
            'product_name.string'               => 'Product name must be text.',
            'product_name.max'                  => 'Product name must not exceed 255 characters.',

            'website.url'                       => 'Website must be a valid URL.',

            'vertical.required'                 => 'Vertical is required.',
            'vertical.in'                       => 'Selected vertical is invalid.',

            'other_vertical.required_if'        => 'Please specify your vertical.',
            'other_vertical.string'             => 'Vertical description must be text.',
            'other_vertical.max'                => 'Vertical description must not exceed 255 characters.',

            'founding_year.required'            => 'Founding year is required.',
            'founding_year.digits'              => 'Founding year must be a 4-digit year.',
            'founding_year.integer'             => 'Founding year must be a valid number.',
            'founding_year.min'                 => 'Founding year cannot be earlier than 1900.',
            'founding_year.max'                 => 'Founding year cannot be in the future.',

            'current_stage.required'            => 'Current stage of startup is required.',
            'current_stage.in'                  => 'Selected stage is invalid.',

            'description.required'              => 'Description is required.',
            'description.max'                   => 'Description is too long.',

            'problem_statement.required'        => 'Problem statement is required.',
            'problem_statement.max'             => 'Problem statement is too long.',

            'solution_description.required'     => 'Solution description is required.',
            'solution_description.max'          => 'Solution description is too long.',

            'revenue.required'                  => 'Revenue is required.',
            'revenue.numeric'                   => 'Revenue must be a number.',
            'revenue.min'                       => 'Revenue cannot be negative.',

            'declaration.accepted'              => 'You must accept the declaration.',
        ];
    }



    /**
    * Get the error messages for the defined validation rules.*
    * @return array
    */
    protected function failedValidation(Validator $validator)
    {
        if($this->ajax())
        {
            throw new HttpResponseException(response()->json([
            'errors' => $validator->errors(),
            'status' => true
            ]));
        }

        return parent::failedValidation($validator);
    }
}
