<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // For job seekers
        $jobsQuery = JobPost::with('company')
            ->whereHas('company')
            ->where('is_active', true);

        // Apply search if provided
        if ($request->has('search')) {
            $searchQuery = $request->input('search');
            $jobsQuery->where(function ($query) use ($searchQuery) {
                $query->where('title', 'like', "%{$searchQuery}%")
                    ->orWhere('description', 'like', "%{$searchQuery}%")
                    ->orWhere('required_skills', 'like', "%{$searchQuery}%")
                    ->orWhereHas('company', function ($q) use ($searchQuery) {
                        $q->where('name', 'like', "%{$searchQuery}%");
                    });
            });
        }

        $jobs = $jobsQuery->latest()->get();
        
        // Transform the jobs data
        $transformedJobs = $jobs->map(function ($job) {
            return [
                'id' => $job->id,
                'title' => $job->title,
                'company' => $job->company->name,
                'description' => $job->description,
                'location' => $job->location,
                'type' => $job->type,
                'experience_level' => $job->experience_level,
                'salary_min' => number_format($job->salary_min, 2),
                'salary_max' => number_format($job->salary_max, 2),
                'required_skills' => is_array($job->required_skills) ? $job->required_skills : [],
                'created_at' => $job->created_at->diffForHumans(),
            ];
        });

        if ($user->type === 'company') {
            return $this->companyIndex();
        }

        return Inertia::render('Jobs/Index', [
            'jobs' => $transformedJobs,
            'filters' => $request->all('search'),
            'userType' => $user->type
        ]);
    }

    public function companyIndex()
    {
        try {
            $jobs = JobPost::where('company_id', Auth::id())
                ->latest()
                ->get()
                ->map(function ($job) {
                    return [
                        'id' => $job->id,
                        'title' => $job->title,
                        'description' => $job->description,
                        'location' => $job->location,
                        'type' => $job->type,
                        'experience_level' => $job->experience_level,
                        'salary_min' => number_format($job->salary_min, 2),
                        'salary_max' => number_format($job->salary_max, 2),
                        'required_skills' => is_array($job->required_skills) ? $job->required_skills : [],
                        'required_documents' => is_array($job->required_documents) ? $job->required_documents : [],
                        'is_active' => $job->is_active,
                        'created_at' => $job->created_at->format('Y-m-d H:i:s'),
                        'applications_count' => $job->applications()->count()
                    ];
                });

            return Inertia::render('Company/Jobs/Index', [
                'jobs' => $jobs,
                'flash' => [
                    'success' => session('success'),
                    'error' => session('error')
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in JobController@companyIndex: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while loading jobs.');
        }
    }

    public function publicIndex()
    {
        try {
            $jobs = JobPost::with('company')
                ->where('is_active', true)
                ->latest()
                ->get()
                ->map(function ($job) {
                    return [
                        'id' => $job->id,
                        'title' => $job->title,
                        'company' => $job->company->name,
                        'location' => $job->location,
                        'type' => $job->type,
                        'required_skills' => is_array($job->required_skills) ? $job->required_skills : [],
                        'tags' => array_merge(
                            [$job->type],
                            $job->is_remote ? ['remote'] : [],
                            $job->experience_level === 'entry' ? ['entry'] : [],
                            $job->experience_level === 'senior' ? ['experienced'] : [],
                            $job->is_urgent ? ['urgent'] : [],
                            $job->has_benefits ? ['benefits'] : []
                        ),
                        'salary_range' => $job->salary_min && $job->salary_max ? 
                            '$' . number_format($job->salary_min) . ' - $' . number_format($job->salary_max) : null,
                        'posted_at' => $job->created_at->diffForHumans(),
                        'description' => $job->description
                    ];
                });

            // Get unique locations for the filter
            $locations = JobPost::where('is_active', true)
                ->distinct()
                ->pluck('location')
                ->values()
                ->all();

            return Inertia::render('Jobs/Index', [
                'jobs' => $jobs,
                'locations' => $locations,
                'filters' => request()->only(['search', 'location', 'type'])
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in JobController@publicIndex: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while loading jobs.');
        }
    }

    public function create()
    {
        return Inertia::render('Company/Jobs/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'type' => 'required|string|in:full-time,part-time,contract,internship',
            'experience_level' => 'required|string|in:entry,mid,senior,lead',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gt:salary_min',
            'required_skills' => 'required|array|min:1',
            'required_documents' => 'nullable|array',
        ]);

        try {
            $job = Auth::user()->jobPosts()->create($validated);
            
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Job posted successfully!',
                    'redirect' => route('company.jobs.index')
                ]);
            }

            return redirect()->route('company.jobs.index')
                ->with('success', 'Job posted successfully!');
        } catch (\Exception $e) {
            \Log::error('Error creating job post: ' . $e->getMessage());
            
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Error creating job post. Please try again.'
                ], 500);
            }

            return back()->withErrors(['error' => 'Error creating job post. Please try again.']);
        }
    }

    public function show(JobPost $job)
    {
        $job->load('company');
        
        return Inertia::render('Jobs/Show', [
            'job' => [
                'id' => $job->id,
                'title' => $job->title,
                'description' => $job->description,
                'location' => $job->location,
                'type' => $job->type,
                'experience_level' => $job->experience_level,
                'salary_min' => number_format($job->salary_min, 2),
                'salary_max' => number_format($job->salary_max, 2),
                'required_skills' => is_array($job->required_skills) ? $job->required_skills : [],
                'required_documents' => is_array($job->required_documents) ? $job->required_documents : [],
                'company' => [
                    'name' => $job->company->name,
                    'description' => $job->company->description,
                ],
                'created_at' => $job->created_at->format('Y-m-d'),
            ]
        ]);
    }

    public function edit(JobPost $job)
    {
        return Inertia::render('Company/Jobs/Edit', [
            'job' => $job
        ]);
    }

    public function update(Request $request, JobPost $job)
    {
        $this->authorize('update', $job);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'type' => 'required|string|in:full-time,part-time,contract,internship',
            'experience_level' => 'required|string|in:entry,mid,senior,lead',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gt:salary_min',
            'required_skills' => 'required|array|min:1',
            'required_documents' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $job->update($validated);

        return redirect()->route('company.jobs.index')
            ->with('success', 'Job updated successfully!');
    }

    public function destroy(JobPost $job)
    {
        $this->authorize('delete', $job);
        
        $job->delete();

        return redirect()->route('company.jobs.index')
            ->with('success', 'Job deleted successfully!');
    }
}
