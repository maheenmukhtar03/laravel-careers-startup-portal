<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CandidateDocument;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use App\Models\CandidateProposal;

class ProposalController extends Controller
{
   /**
     * Display the Proposal detail .
     *
     * @param  \App\Models\Candidate  $candidate
     * @return \Illuminate\Http\Response
     */
    public function detail(Request $request)
    {
        try 
        {
            $data = array();
            $candidateDocumentObject            = new CandidateDocument();
            $candidateProposalObject            = new CandidateProposal();

            $candidateId                       = (int) $request->segment(4);

            $documentName                       = config('constants.document_proposal');
            $candidateProposals                 = $candidateDocumentObject->getDocumentsName($candidateId,$documentName);
            $candidateIdeasCoverLetter          = $candidateProposalObject->getCandidateIdeasCoverLetter($candidateId);

            $data['candidateProposals']         = $candidateProposals;
            $data['candidateProposalsCount']    = count($candidateProposals);
            $data['candidateIdeasCoverLetter']  = $candidateIdeasCoverLetter;

            return view('backend.candidates.proposal.detail')->with($data);
        }
        catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);
            
        }	
    }
}
