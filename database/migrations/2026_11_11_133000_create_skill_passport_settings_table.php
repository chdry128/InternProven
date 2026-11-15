<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skill_passport_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();
            
            // Master switch — if false, no public passport exists
            $table->boolean('public_profile_enabled')->default(false);
            
            // URL slug — /student/{slug} — nullable until user picks one
            $table->string('public_slug')->nullable()->unique();
            
            // Optional tagline shown at top of passport
            $table->text('public_bio')->nullable();
            
            // Per-field visibility toggles
            $table->boolean('show_profile_picture')->default(false);
            $table->boolean('show_full_name')->default(false);
            $table->boolean('show_education')->default(false);
            $table->boolean('show_projects')->default(true);
            $table->boolean('show_skills')->default(true);
            $table->boolean('show_certificates')->default(true);
            $table->boolean('show_contact_links')->default(false);
            
            // JSON: {github: ?, linkedin: ?, portfolio: ?, email: ?}
            $table->json('contact_links')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skill_passport_settings');
    }
};

