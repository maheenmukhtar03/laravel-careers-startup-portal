<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class CandidateProposal extends Model
{
    use HasFactory;
    protected $table = "candidate_proposal";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'candidate_id', 
        'name',
        'email',
        'phone',
        'gender',
        'level_of_education',
        'institute_name',
        'linkedin',
        'startup_name',
        'product_name',
        'website',
        'vertical',
        'other_vertical',
        'founding_year',
        'current_stage',
        'description',
        'problem_statement',
        'solution_description',
        'revenue',
        'declaration',
        'cover_letter', 
        'created_at', 
        'updated_at'
    ];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }
    
    function getCandidateIdeasCoverLetter($candidateId=0){
        return CandidateProposal::select('cover_letter')->where(['candidate_id' =>$candidateId])->first();
    }

    function createProposalCoverLetter($postData=array())
    {
        $candidateId        = Auth::guard('candidate')->user()->id;
        $coverLetter        = Arr::get($postData, 'cover_letter');
        
        $candidateProposal = CandidateProposal::updateOrCreate(
            ['candidate_id' => $candidateId],
            ['cover_letter' => $coverLetter]
        );

        return $candidateProposal;

    }

}
