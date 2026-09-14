<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_pages', function (Blueprint $table) {
            $table->id();
            $table->string('title')->default('About Page');
            $table->string('history_heading')->nullable();
            $table->string('history_tagline')->nullable();
            $table->text('history_paragraph_1')->nullable();
            $table->text('history_paragraph_2')->nullable();
            $table->string('history_highlight_title')->nullable();
            $table->text('history_highlight_text')->nullable();
            $table->string('history_image')->nullable();
            $table->string('history_image_caption')->nullable();
            $table->json('compass_cards')->nullable();
            $table->json('core_values')->nullable();
            $table->string('training_heading')->nullable();
            $table->string('training_image')->nullable();
            $table->string('training_image_caption')->nullable();
            $table->text('training_paragraph_1')->nullable();
            $table->text('training_paragraph_2')->nullable();
            $table->json('milestones')->nullable();
            $table->string('bottom_cta_title')->nullable();
            $table->text('bottom_cta_text')->nullable();
            $table->string('bottom_cta_button_1_text')->nullable();
            $table->string('bottom_cta_button_1_url')->nullable();
            $table->string('bottom_cta_button_2_text')->nullable();
            $table->string('bottom_cta_button_2_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_pages');
    }
};
