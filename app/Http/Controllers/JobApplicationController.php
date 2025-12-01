<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class JobApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = JobApplication::with(['jobPost', 'jobPost.company'])
            ->where('applicant_id', Auth::id())
            ->orderBy('created_at', 'desc');

        // Handle search/filter
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->whereHas('jobPost', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('company', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->has('status')) {
            $query->where('status', $request->input('status'));
        }

        $applications = $query->paginate(10)
            ->through(function ($application) {
                return [
                    'id' => $application->id,
                    'job_title' => $application->jobPost->title,
                    'company_name' => $application->jobPost->company->name,
                    'company_logo' => $application->jobPost->company->logo_url,
                    'status' => $application->status,
                    'applied_at' => $application->created_at->diffForHumans(),
                    'documents' => collect($application->documents)->map(function ($doc) {
                        return [
                            'name' => $doc['name'],
                            'path' => Storage::url($doc['path']),
                            'type' => $doc['type'],
                            'size' => $doc['size'],
                        ];
                    }),
                    'cover_letter' => $application->cover_letter,
                ];
            });

        return Inertia::render('Applications/Index', [
            'applications' => $applications,
            'filters' => [
                'search' => $request->input('search', ''),
                'status' => $request->input('status', ''),
            ],
        ]);
    }

    public function store(Request $request, JobPost $job)
    {
        try {
            Log::info('Starting job application submission', [
                'user_id' => Auth::id(),
                'job_id' => $job->id,
                'request_data' => $request->all(),
                'files' => $request->hasFile('documents') ? count($request->file('documents')) : 0
            ]);

            // Validate the request
            $validated = $request->validate([
                'cover_letter' => 'required|string|min:50',
                'documents' => 'required|array|min:1',
                'documents.*' => [
                    'required',
                    'file',
                    'mimes:pdf,doc,docx',
                    'max:20480', // 20MB max
                ],
            ], [
                'documents.required' => 'Please upload at least one document.',
                'documents.min' => 'Please upload at least one document.',
                'documents.*.mimes' => 'Documents must be in PDF or Word format.',
                'documents.*.max' => 'Each document must not exceed 20MB.',
                'cover_letter.required' => 'A cover letter is required.',
                'cover_letter.min' => 'Your cover letter should be at least 50 characters long.'
            ]);

            Log::info('Validation passed', [
                'document_count' => count($request->file('documents'))
            ]);

            // Check if user has already applied
            $existingApplication = JobApplication::where('job_post_id', $job->id)
                ->where('applicant_id', Auth::id())
                ->exists();

            if ($existingApplication) {
                Log::warning('User tried to apply multiple times', [
                    'user_id' => Auth::id(),
                    'job_id' => $job->id
                ]);
                return back()->with('error', 'You have already applied for this position.');
            }

            // Handle document uploads
            $documents = [];
            $uploadedFiles = [];
            
            foreach ($request->file('documents') as $index => $document) {
                try {
                    if (!$document->isValid()) {
                        throw new \Exception('Invalid file upload: ' . $document->getErrorMessage());
                    }

                    $originalName = $document->getClientOriginalName();
                    $size = $document->getSize();
                    $mimeType = $document->getMimeType();

                    Log::info('Processing document', [
                        'index' => $index,
                        'original_name' => $originalName,
                        'size' => $size,
                        'mime_type' => $mimeType,
                        'error' => $document->getError(),
                        'path' => $document->getPath(),
                    ]);

                    $safeFileName = str_replace(['#', '/', '\\', ' '], '-', $originalName);
                    $fileName = time() . '_' . $safeFileName;
                    
                    // Create directory if it doesn't exist
                    $directory = storage_path('app/public/applications/' . Auth::id() . '/' . $job->id);
                    if (!file_exists($directory)) {
                        mkdir($directory, 0777, true);
                    }

                    Log::info('Moving file', [
                        'from' => $document->getPathname(),
                        'to' => $directory . '/' . $fileName
                    ]);
                    
                    // Move file directly
                    if (!$document->move($directory, $fileName)) {
                        throw new \Exception('Failed to move file: ' . $originalName);
                    }
                    
                    $path = 'applications/' . Auth::id() . '/' . $job->id . '/' . $fileName;
                    
                    Log::info('Document uploaded successfully', [
                        'path' => $path,
                        'directory' => $directory,
                        'fileName' => $fileName
                    ]);

                    $documents[] = [
                        'path' => $path,
                        'name' => $originalName,
                        'type' => $mimeType,
                        'size' => $size,
                        'uploaded_at' => now()->toDateTimeString()
                    ];
                    $uploadedFiles[] = $path;
                } catch (\Exception $e) {
                    Log::error('Document upload failed', [
                        'error' => $e->getMessage(),
                        'file' => $originalName ?? 'unknown',
                        'trace' => $e->getTraceAsString()
                    ]);

                    // If any file upload fails, delete the previously uploaded files
                    foreach ($uploadedFiles as $file) {
                        $fullPath = storage_path('app/public/' . $file);
                        if (file_exists($fullPath)) {
                            unlink($fullPath);
                        }
                    }
                    return back()->with('error', 'Failed to upload documents. Please try again. Error: ' . $e->getMessage());
                }
            }

            // Create the application
            $application = new JobApplication([
                'job_post_id' => $job->id,
                'applicant_id' => Auth::id(),
                'cover_letter' => $validated['cover_letter'],
                'documents' => $documents,
                'status' => 'pending',
                'applied_at' => now()
            ]);

            Log::info('Application data prepared', [
                'application_data' => $application->toArray()
            ]);

            $application->save();

            Log::info('Application created successfully', [
                'application_id' => $application->id
            ]);

            return redirect()->route('dashboard')->with('success', 'Application submitted successfully! You can track its status in your dashboard.');

        } catch (\Exception $e) {
            Log::error('Application submission failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Failed to submit application. Error: ' . $e->getMessage());
        }
    }

    public function show(JobApplication $application)
    {
        $this->authorize('view', $application);
        
        $application->load(['jobPost', 'applicant']);

        return Inertia::render('JobSeeker/Applications/Show', [
            'application' => $application
        ]);
    }

    public function updateStatus(Request $request, JobApplication $application)
    {
        $this->authorize('updateStatus', $application);

        $validated = $request->validate([
            'status' => 'required|in:pending,reviewed,accepted,rejected',
            'notes' => 'nullable|string',
        ]);

        $application->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'],
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Application status updated successfully!');
    }
}
