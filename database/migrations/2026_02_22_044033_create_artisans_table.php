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
        Schema::create('artisans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->text('bio')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('avatar')->nullable();
            $table->integer('experience_years')->default(0);
            $table->text('service_areas')->nullable();
            $table->integer('service_radius')->default(10); // in kilometers
            $table->enum('availability', ['immediate', '1-week', '2-weeks', '1-month'])->default('1-week');
            $table->enum('pricing_type', ['per_job', 'hourly', 'negotiable'])->default('per_job');
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->decimal('starting_rate', 10, 2)->nullable();
            $table->decimal('average_rating', 3, 2)->default(0);
            $table->integer('total_jobs_completed')->default(0);
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_active')->default(true);
            $table->enum('verification_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('id_document')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Artisan Skills pivot table
        Schema::create('artisan_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('artisan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        // Portfolio photos
        Schema::create('portfolio_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('artisan_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Certifications
        Schema::create('certifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('artisan_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_type')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certifications');
        Schema::dropIfExists('portfolio_photos');
        Schema::dropIfExists('artisan_skills');
        Schema::dropIfExists('artisans');
    }
};