<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

use function Symfony\Component\Clock\now;

class DashboardController extends Controller
{
    //
    public function index(){

        //Last 30 day active user (job seeker role)
        $activeUsers = User::where('last_login_at', '>=', Carbon::now()->subDays(30))
        ->where('role', 'job-seeker')->count();

        //total job (no deleted)
        $totalJobs= JobVacancy::whereNull('deleted_at')->count();

         //total applictaion (no deleted)
        $totalApplication = JobApplication::whereNull('deleted_at')->count();

        //all in one variable
        $analytics = [
            'activeUsers' =>$activeUsers,
            'totalJobs' =>$totalJobs,
            'totalApplication' =>$totalApplication,

        ];

        //most applied jobs

        $mostAppliedJobs = JobVacancy::withCount('jobApplications as totalCount')->whereNull('deleted_at')
        ->orderByDesc('totalCount')
        ->limit(5)
        ->get();
         
        //conversin rates
         $conversionRates = JobVacancy::withCount('jobApplications as totalCount')
         ->having('totalCount', '>' , 0)
         ->orderByDesc('totalCount')
         ->limit(5)
         ->get()
         ->map(function($job){
            if($job->viewCount > 0){
                $job->conversionrate = round($job->totalCount / $job->viewCount * 100, 2);
            }
            else
            {
                $job->conversionrate = 0;
            }

            return $job;
               

         });

        return view('dashboard.index',compact('analytics','mostAppliedJobs','conversionRates'));
    }
}
