<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\CandidateDocument;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class CandidateProposalRequest extends FormRequest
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
        $candidateDocumentObject            = new CandidateDocument();
        $candidateId                        = Auth::guard('candidate')->user()->id;
        
        $documentName                       = config('constants.document_proposal');
        $candidateProposals                 =  $candidateDocumentObject->getDocumentsName($candidateId,$documentName);

        $conditionAttachment            = 'nullable';
        if($candidateProposals->isEmpty()) 
        {
            $conditionAttachment                = 'required';
        }

        return [
            'attachment'                       => $conditionAttachment,
            'cover_letter'                     => 'required|max:65000',
        ];
    }

         /**
     * Custom message for validation
     *
     * @return array
     */
    public function messages()
    {
        return 
        [
                'attachment.required'           => 'Proposals field is required!',
                #cover_letter
                'cover_letter.required'         => 'The Cover Letter field is required!',
                'cover_letter.max'              => 'The Title must not be greater than :max characters.!',
        ];
    }
}
