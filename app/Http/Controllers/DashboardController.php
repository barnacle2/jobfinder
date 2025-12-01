<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobPost;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->type === 'company') {
            return Inertia::render('Company/Dashboard', [
                'user' => $user,
                'activeJobs' => JobPost::where('company_id', $user->id)->where('is_active', true)->count(),
                'totalApplications' => JobApplication::whereHas('jobPost', function ($query) use ($user) {
                    $query->where('company_id', $user->id);
                })->count(),
                'newApplications' => JobApplication::whereHas('jobPost', function ($query) use ($user) {
                    $query->where('company_id', $user->id);
                })->where('status', 'pending')->count()
            ]);
        }

        // For job seekers
        $searchQuery = $request->input('search');
        $jobsQuery = JobPost::with('company')
            ->whereHas('company')  // This ensures we only get jobs that have a company
            ->where('is_active', true);

        if ($searchQuery) {
            $jobsQuery->where(function ($query) use ($searchQuery) {
                $query->where('title', 'like', "%{$searchQuery}%")
                    ->orWhere('description', 'like', "%{$searchQuery}%")
                    ->orWhere('required_skills', 'like', "%{$searchQuery}%")
                    ->orWhereHas('company', function ($q) use ($searchQuery) {
                        $q->where('name', 'like', "%{$searchQuery}%");
                    });
            });
        }

        $recommendedJobs = $jobsQuery->latest()
            ->take(6)
            ->get()
            ->map(function ($job) {
                return [
                    'id' => $job->id,
                    'title' => $job->title,
                    'company' => $job->company->name,
                    'location' => $job->location,
                    'type' => $job->type,
                    'salary_min' => number_format($job->salary_min, 2),
                    'salary_max' => number_format($job->salary_max, 2),
                    'posted_at' => $job->created_at->diffForHumans(),
                ];
            });

        $recentApplications = JobApplication::with(['jobPost.company'])
            ->where('applicant_id', $user->id)
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($application) {
                return [
                    'id' => $application->id,
                    'job_title' => $application->jobPost->title,
                    'company' => $application->jobPost->company->name,
                    'status' => $application->status,
                    'applied_at' => $application->created_at->diffForHumans(),
                ];
            });

        return Inertia::render('Dashboard', [
            'user' => $user,
            'recommendedJobs' => $recommendedJobs,
            'recentApplications' => $recentApplications,
            'filters' => [
                'search' => $searchQuery
            ]
        ]);
    }
}
