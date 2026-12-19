<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CandidateDocument;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Frontend\CandidateProposalRequest;
use App\Models\CandidateProposal;

class ProposalController extends Controller
{
    //
    function proposeIdeaForm()
    {
        try
		{ 
            $data = array();
            $candidateDocumentObject            = new CandidateDocument();
            $candidateProposalObject            = new CandidateProposal();

            $candidateId                        = Auth::guard('candidate')->user()->id;
            $documentName                       = config('constants.document_proposal');
            $candidateProposals                 = $candidateDocumentObject->getDocumentsName($candidateId,$documentName);
            $candidateIdeasCoverLetter          = $candidateProposalObject->getCandidateIdeasCoverLetter($candidateId);

            $data['candidateProposals']         = $candidateProposals;
            $data['candidateProposalsCount']    = count($candidateProposals);
            $data['candidateIdeasCoverLetter']  = $candidateIdeasCoverLetter;

            return view('frontend.candidates.proposal.propose-your-ideas')->with($data);
        }
        catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);
        }	
    }

    /**
     * uploadProposal
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    function submitProposal(CandidateProposalRequest $request)
    {
        try
		{
            $validateValues = $request->validated();

            if(!empty($validateValues))
            {
                $candidateProposalObject            = new CandidateProposal();
                $candidateProposal                  = $candidateProposalObject->createProposalCoverLetter($validateValues);
                if($candidateProposal)
                {
                    return redirect()->route('propose.your.idea')->with('success', "Idea proposed successfully.");
                }
                else
                {
                    return redirect()->route('propose.your.idea')
                    ->withErrors(['error' => "Idea could not be proposed successfully. Please try again."]);
                }
            }
            else
            {
                return redirect()->route('propose.your.idea')
                    ->withErrors(['error' => "Whoops, looks like something went wrong."]);
            }

        }catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);
            
        }
    }
}
