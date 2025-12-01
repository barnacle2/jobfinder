<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class CompanyDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $activeJobs = JobPost::where('company_id', $user->id)
            ->where('is_active', true)
            ->count();
            
        $totalApplications = JobApplication::whereHas('jobPost', function ($query) use ($user) {
            $query->where('company_id', $user->id);
        })->count();
        
        $newApplications = JobApplication::whereHas('jobPost', function ($query) use ($user) {
            $query->where('company_id', $user->id);
        })
        ->where('status', 'pending')
        ->count();

        return Inertia::render('Company/Dashboard', [
            'activeJobs' => $activeJobs,
            'totalApplications' => $totalApplications,
            'newApplications' => $newApplications,
        ]);
    }
}
