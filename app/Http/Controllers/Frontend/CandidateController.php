<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use App\Models\Candidate;

class CandidateController extends Controller
{
    public function candidateCoverLetterUpdate(Request $request, $candidateId)
    {
        $candidateCoverLetter = $request->input('cover_letter');
        $candidateObject = new Candidate;
        $candidateUpdatedCoverLetter = $candidateObject->updateCandidateCoverLetter($candidateId, $candidateCoverLetter);
        
        if($candidateUpdatedCoverLetter)
        {
            return redirect()->back()->with('success', "Cover Letter Updated successfully.");        
        }
        else
        {
            return redirect()->back()->withErrors(['error' =>"Unable to update cover letter. Please try again!"]);        
        }
    }
    
}