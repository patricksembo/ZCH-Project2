<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('department_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained()->cascadeOnDelete();
            $table->string('slug');
            $table->string('title');
            $table->string('hero_image')->nullable();
            $table->text('content_text')->nullable();
            $table->string('content_image')->nullable();
            $table->json('services')->nullable();
            $table->text('hours')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('contact_email')->nullable();
            $table->text('summary')->nullable();
            $table->json('related_units')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();

            $table->unique(['department_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('department_units');
    }
};
