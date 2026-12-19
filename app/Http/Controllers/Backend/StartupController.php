<?php

namespace App\Http\Controllers\Backend;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\CandidateProposal;
use App\Models\Startup;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class StartupController extends Controller
{
    public function index(Request $request)
    {
        $startups = CandidateProposal::select('candidate_proposal.*');

        // $dashboardFilter = $request->query('dashboard_filter');

        // if (!empty($dashboardFilter)) {
        //     $datesArray = Helper::getDateByFilterValue($dashboardFilter);
        //     $startDate = Arr::get($datesArray, 'startDate');
        //     $endDate = Arr::get($datesArray, 'endDate');
        //     $startup->whereBetween('startup.created_at', [$startDate, $endDate]);
        // }

        $created_at_from = $request->input('created_at_from');
        $created_at_to = $request->input('created_at_to');

        if ($created_at_from) {
            $from = $created_at_from . ' 00:00:00';
            $startups->where('candidate_proposal.created_at', '>=', $from);

            if ($created_at_to) {
                $to = $created_at_to . ' 23:59:59';
                $startups->where('candidate_proposal.created_at', '<=', $to);
            }
        }

        // Rename to match Blade view expectations
        $startups = $startups->orderBy('candidate_proposal.id', 'DESC')
                                ->paginate(config('constants.per_page'));

        $filterData = [
            'created_at_from'     => $created_at_from,
            'created_at_to'       => $created_at_to,
        ];

        return view('backend.startups.index', compact(
            'startups',
            'filterData'
        ));
    }

    public function show($candidateId)
    {
        $startups = CandidateProposal::where('candidate_id', $candidateId)->first();
        
        $instituteIds = explode(',', $startups->institute_name ?? '');
        $institutes = \App\Models\Institute::whereIn('id', $instituteIds)->pluck('name')->toArray();
        $startups->institute_names = implode(', ', array_map(fn($name) => "\"$name\"", $institutes));
        $documents  = CandidateDocument::where('candidate_id', $candidateId)->where('document_name','startup')->get();

        return view('backend.startups.show',compact('startups','documents'));
    }
}
