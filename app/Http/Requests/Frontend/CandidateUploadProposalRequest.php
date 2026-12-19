<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Rules\UploadDocumentNameValidation;

class CandidateUploadProposalRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {       
        return [
            'selected'                  => ['required',new UploadDocumentNameValidation],
            'attachment.*'                => 'required|mimes:pdf,doc,docx|min:1|max:1024', 
        ];       
    }


      /**
     * Custom message for validation
     *
     * @return array
     */
    public function messages()
    {
         return [
                     
                #attachment
                'attachment.*.required'   => 'The Proposal is required!',
                'attachment.*.mimes'      => 'The Proposal must be a file of type: doc,docx,pdf!',
                'attachment.*.min'        => 'The Proposal must be at least 1 kilobytes!',
                'attachment.*.max'        => 'The Proposal must not be greater than 1 Mb!',
         ];
    }


    /**
    * Get the error messages for the defined validation rules.*
    * @return array
    */
    protected function failedValidation(Validator $validator)
    { 
        throw new HttpResponseException(response()->json([
        'errors' => $validator->errors()->all(),
        'status' => true
        ]));
    }
}
