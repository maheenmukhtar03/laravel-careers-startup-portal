<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Candidate;
use App\Http\Controllers\Frontend\HomeController;

class CandidateAuthentication
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('candidate')->check()) {
            $currentURL = url()->current();

            \Session::put('lastUrl', $currentURL);

            return redirect(route('signin.show'));    
        }
        else
        {
           // return $this->profileFieldsChecker();
        }

        return $next($request);
    }


    public function profileFieldsChecker()
    {
        $candidate = Auth::guard('candidate')->user();
        
        if(!empty($candidate))
        {
            $candidateId                = Auth::guard('candidate')->user()->id;
            $email                      = Auth::guard('candidate')->user()->email;
            $areaOfInterestOptionId     = Auth::guard('candidate')->user()->area_of_interest_option_id;

            $profileFieldEmpty = false;
            if(!isset($email))
            {
                $profileFieldEmpty = true;
            }
            else if(!isset($areaOfInterestOptionId))
            {
                $profileFieldEmpty = true;
            }

            //if fields are empty then rediredt to complete-essential-profile
            if(!empty($profileFieldEmpty))
            {
                return redirect(route('candidate.essential.profile'));   
                //return response()->view('frontend.candidates.complete-essential-profile');
            }
            else
            {
                return true;
            }
        }
        
    }
}
