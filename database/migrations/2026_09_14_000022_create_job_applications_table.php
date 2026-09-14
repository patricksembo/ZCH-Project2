<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('gender')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('national_id')->nullable();
            $table->string('phone');
            $table->string('email');
            $table->text('address')->nullable();
            $table->string('department')->nullable();
            $table->string('position_title')->nullable();
            $table->string('employment_type')->nullable();
            $table->unsignedInteger('years_experience')->nullable();
            $table->string('highest_qualification')->nullable();
            $table->string('institution_name')->nullable();
            $table->unsignedSmallInteger('year_completed')->nullable();
            $table->text('certifications')->nullable();
            $table->string('cv_file')->nullable();
            $table->json('academic_certificates')->nullable();
            $table->text('cover_letter')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
