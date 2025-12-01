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
        Schema::table('job_posts', function (Blueprint $table) {
            $table->boolean('is_remote')->default(false)->after('location');
            $table->boolean('is_urgent')->default(false)->after('is_remote');
            $table->boolean('has_benefits')->default(false)->after('is_urgent');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_posts', function (Blueprint $table) {
            $table->dropColumn([
                'is_remote',
                'is_urgent',
                'has_benefits'
            ]);
        });
    }
};
