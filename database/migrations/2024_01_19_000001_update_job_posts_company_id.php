<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\JobPost;
use App\Models\User;
use App\Models\Company;

return new class extends Migration
{
    public function up(): void
    {
        // First, get all job posts
        $jobPosts = JobPost::all();

        foreach ($jobPosts as $jobPost) {
            // Find the user who posted this job
            $user = User::find($jobPost->company_id);
            
            if ($user) {
                // Get or create company for this user
                $company = Company::firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'name' => $user->company_name ?? 'My Company',
                        'industry' => $user->industry ?? 'Other',
                    ]
                );

                // Update the job post with the correct company_id
                $jobPost->update(['company_id' => $company->id]);
            }
        }
    }

    public function down(): void
    {
        // This migration is not reversible
    }
};
