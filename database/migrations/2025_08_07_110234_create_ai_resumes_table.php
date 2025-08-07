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
        Schema::create('ai_resumes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('full_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('website')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('github')->nullable();
            $table->text('professional_summary')->nullable();
            $table->string('target_role')->nullable(); // e.g., "Software Engineer", "Marketing Manager"
            $table->string('experience_level')->nullable(); // e.g., "Entry", "Mid", "Senior", "Executive"
            $table->string('template')->default('modern'); // e.g., "modern", "classic", "creative"
            $table->json('skills')->nullable();
            $table->json('education')->nullable();
            $table->json('certifications')->nullable();
            $table->json('projects')->nullable();
            $table->json('languages')->nullable();
            $table->string('pdf_path')->nullable(); // Store generated PDF path
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_resumes');
    }
};
