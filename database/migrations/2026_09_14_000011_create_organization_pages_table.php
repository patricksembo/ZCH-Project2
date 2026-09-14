<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_pages', function (Blueprint $table) {
            $table->id();
            $table->string('title')->default('Organization Charts');
            $table->string('organogram_heading')->nullable();
            $table->text('organogram_intro')->nullable();
            $table->string('organogram_image')->nullable();
            $table->string('structure_heading')->nullable();
            $table->text('structure_intro')->nullable();
            $table->string('structure_image')->nullable();
            $table->string('cta_title')->nullable();
            $table->text('cta_text')->nullable();
            $table->string('cta_button_1_text')->nullable();
            $table->string('cta_button_1_url')->nullable();
            $table->string('cta_button_2_text')->nullable();
            $table->string('cta_button_2_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_pages');
    }
};
