<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resumes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Resume metadata
            $table->string('title')->default('My Resume');
            $table->string('template')->default('modern'); // 'modern' | 'classic' | 'minimal'

            // Personal info (single-valued, JSON for flexibility)
            $table->json('personal_info')->nullable();

            // Professional summary (free text, single value)
            $table->text('summary')->nullable();

            // Variable-length sections (JSON arrays)
            $table->json('education')->nullable();
            $table->json('experience')->nullable();
            $table->json('skills')->nullable();
            $table->json('projects')->nullable();
            $table->json('certifications')->nullable();

            // Tracking
            $table->timestamp('last_auto_fill_at')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('user_id');
            $table->index(['user_id', 'updated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resumes');
    }
};

