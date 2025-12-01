<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('type')->default('applicant'); // 'company' or 'applicant'
            
            // Company-specific fields
            $table->string('company_name')->nullable();
            $table->string('industry')->nullable();
            
            // Applicant-specific fields
            $table->string('full_name')->nullable();
            $table->string('phone')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'type',
                'company_name',
                'industry',
                'full_name',
                'phone'
            ]);
        });
    }
};
