<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StartupStoreRequest;
use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\Institute;
use App\Models\Startup;
use App\Models\StartupDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Http\Traits\UploadDocumentsTrait;
use App\Models\CandidateProposal;

class StartupController extends Controller
{
    use UploadDocumentsTrait; 

    public function startupForm(Request $request)
    {
        $candidateId      = Auth::guard('candidate')->user()->id; 
        $levelOfEducation = config('constants.level_of_educations');
        $genderOptions    = config('constants.gender_options');
        $institutes       = Institute::all();
        $countries        = config('constants.countries');
        $noOfFounders     = config('constants.no_of_founders');
        $vertical         = config('constants.vertical');
        $stage            = config('constants.stage');
        $booleanOptions   = config('constants.boolean_options');
        $status           = config('constants.status');
        $motivation       = config('constants.motivation');
        $challenge        = config('constants.challenge');
        $proposal         = CandidateProposal::where('candidate_id', $candidateId)->first();
        $documents        = CandidateDocument::where('candidate_id', $candidateId)->where('document_name','startup')->get();

        $data = [
            'levelOfEducation' => $levelOfEducation,
            'genderOptions'    => $genderOptions,
            'institutes'       => $institutes,
            'countries'        => $countries,
            'noOfFounders'     => $noOfFounders,
            'vertical'         => $vertical,
            'stage'            => $stage,
            'booleanOptions'   => $booleanOptions,
            'status'           => $status,
            'motivation'       => $motivation,
            'challenge'        => $challenge,
            'proposal'         => $proposal,
            'documents'        => $documents,
        ];

        if (count($request->all()) === 0) 
        {
            if (!empty(\Session::get('startupFiles'))) 
            {
                $startupFiles = \Session::get('startupFiles');

                foreach ($startupFiles as $fileToRemove => $startupFile) 
                {
                    //get Files from session and remove
                    $fileNameWithPath = "temp/" . $fileToRemove;
                    $this->removeTempFile($fileNameWithPath);
                }

                $this->unsetstartupFilesSession();
            }
        }
        
        return view('frontend.startup.startup_form')->with($data);
    }

    public function startupPerform(StartupStoreRequest $request)
    {
        try {

            $candidateId            = Auth::guard('candidate')->user()->id; 
            $validated = $request->validated();
            // Prepare startup data
            $startupData = [
                'name'                  => Arr::get($validated,'name'),
                'email'                 => Arr::get($validated,'email'),
                'phone'                 => Arr::get($validated,'phone'),
                'gender'                => Arr::get($validated,'gender'),
                'level_of_education'    => Arr::get($validated,'level_of_education'),
                'institute_name'        => implode(', ', Arr::get($validated,'institute_name')), // comma-separated
                'linkedin'              => Arr::get($validated,'linkedin') ?? null,
                'startup_name'          => Arr::get($validated,'startup_name'),
                'product_name'          => Arr::get($validated,'product_name'),
                'website'               => Arr::get($validated,'website') ?? null,
                'vertical'              => Arr::get($validated,'vertical'),
                'other_vertical'        => Arr::get($validated,'other_vertical') ?? null,
                'founding_year'         => Arr::get($validated,'founding_year'),
                'current_stage'         => Arr::get($validated,'current_stage'),
                'description'           => Arr::get($validated,'description'),
                'problem_statement'     => Arr::get($validated,'problem_statement'),
                'solution_description'  => Arr::get($validated,'solution_description'),
                'revenue'               => Arr::get($validated,'revenue'),
                'declaration'           => Arr::get($validated,'declaration') ? 1:0,
                'candidate_id'          => $candidateId,
            ];

            $startup = CandidateProposal::updateOrCreate(['candidate_id' => $candidateId], $startupData);

            if ($startup && $startup->id) {
                $startupFiles = session('startupFiles', []);

                foreach ($startupFiles as $fileData) {
                    $fileName = Arr::get($fileData, 'file');
                    $originalFile = Arr::get($fileData, 'original_file');
                    
                    CandidateDocument::create([
                        'candidate_id'          => $candidateId,
                        'document_name'         => 'startup',
                        'startup_id'            => $startup->id,
                        'name'                  => 'startups',
                        'file'                  => $fileName,
                        'original_file'         => $originalFile,
                    ]);

                    $source = Storage::disk('local')->path('temp/' . $fileName);
                    $destination = public_path(config('constants.files.douments'). $fileName);

                    if (Storage::disk('local')->exists('temp/' . $fileName)) {
                        File::move($source, $destination);
                    }
                }

                $this->unsetstartupFilesSession();

                session()->flash('success','Your form has been submitted and is under the observation of our team. We will try to reach out as soon as possible.');
                return response()->json([
                    'status' => true
                ]);
            }

            return response()->json([
                'status' => false,
                'message' => 'Failed to submit the startup form. Please try again.'
            ]);

        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }

    public function unsetstartupFilesSession()
    {
        \Session::forget('startupFiles');
    }

}
