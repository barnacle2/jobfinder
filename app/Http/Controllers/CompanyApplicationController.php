<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobPost;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;

class CompanyApplicationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Check if user has a company
        if (!$user->company) {
            // Create a company for the user if they don't have one
            $company = Company::create([
                'user_id' => $user->id,
                'name' => $user->company_name ?? 'My Company',
                'industry' => $user->industry ?? 'Other',
            ]);
            
            // Refresh user to load the new company relationship
            $user->refresh();
        }

        // Log for debugging
        Log::info('Company ID: ' . $user->company->id);
        
        // Get all jobs posted by the company
        $jobIds = JobPost::where('company_id', $user->company->id)
            ->pluck('id');
            
        Log::info('Job IDs: ' . $jobIds->join(', '));

        $query = JobApplication::with(['jobPost', 'applicant'])
            ->whereIn('job_post_id', $jobIds)
            ->join('job_posts', 'job_posts.id', '=', 'job_applications.job_post_id')
            ->join('companies', 'companies.id', '=', 'job_posts.company_id')
            ->where('companies.id', $user->company->id);

        // Log the SQL query for debugging
        Log::info('SQL Query: ' . $query->toSql());
        Log::info('Query Bindings: ' . json_encode($query->getBindings()));

        // Handle search
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->whereHas('applicant', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhereHas('jobPost', function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%");
                });
            });
        }

        // Handle status filter
        if ($request->has('status') && $request->input('status') !== '') {
            $query->where('status', $request->input('status'));
        }

        // Handle job filter
        if ($request->has('job_id') && $request->input('job_id') !== '') {
            $query->where('job_post_id', $request->input('job_id'));
        }

        $applications = $query->paginate(10)
            ->through(function ($application) {
                return [
                    'id' => $application->id,
                    'job_title' => $application->jobPost->title,
                    'applicant_name' => $application->applicant->name,
                    'applicant_email' => $application->applicant->email,
                    'status' => $application->status,
                    'applied_at' => $application->created_at->diffForHumans(),
                    'cover_letter' => $application->cover_letter,
                    'documents' => collect($application->documents)->map(function ($doc) {
                        return [
                            'name' => $doc['name'],
                            'path' => asset('storage/' . $doc['path']),
                            'type' => $doc['type'],
                            'size' => $doc['size'],
                        ];
                    }),
                ];
            });

        // Log the results for debugging
        Log::info('Total Applications: ' . $applications->total());

        // Get all jobs for the filter dropdown
        $jobs = JobPost::where('company_id', $user->company->id)
            ->select('id', 'title')
            ->orderBy('title')
            ->get();

        return Inertia::render('Company/Applications/Index', [
            'applications' => $applications,
            'jobs' => $jobs,
            'filters' => [
                'search' => $request->input('search', ''),
                'status' => $request->input('status', ''),
                'job_id' => $request->input('job_id', ''),
            ],
        ]);
    }

    public function updateStatus(Request $request, JobApplication $application)
    {
        $user = Auth::user();
        
        if (!$user->company) {
            return back()->with('error', 'Company profile not found.');
        }

        // Verify the application belongs to a job posted by this company
        $jobIds = JobPost::where('company_id', $user->company->id)
            ->pluck('id');

        if (!$jobIds->contains($application->job_post_id)) {
            return back()->with('error', 'Unauthorized action.');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,reviewing,accepted,rejected',
            'feedback' => 'nullable|string|max:1000',
        ]);

        $application->update([
            'status' => $validated['status'],
            'feedback' => $validated['feedback'] ?? null,
        ]);

        return back()->with('success', 'Application status updated successfully.');
    }
}
