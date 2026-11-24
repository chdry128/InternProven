<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Additive and backward-compatible migration establishing Curriculum Versioning.
     */
    public function up(): void
    {
        // 1. Create curriculum_versions table
        if (!Schema::hasTable('curriculum_versions')) {
            Schema::create('curriculum_versions', function (Blueprint $table) {
                $table->string('id', 50)->primary();
                $table->string('internship_id', 50);
                $table->string('version_number', 20)->default('v1.0.0');
                $table->string('version_title', 255)->default('Initial Curriculum Baseline');
                $table->text('version_description')->nullable();
                $table->text('change_summary')->nullable();
                $table->string('status', 20)->default('published'); // draft, published, archived
                $table->boolean('is_current')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamp('published_at')->nullable();
                $table->timestamps();

                $table->index(['internship_id', 'status']);
                $table->index(['internship_id', 'is_current']);
                $table->unique(['internship_id', 'version_number'], 'idx_cver_internship_version');

                $table->foreign('internship_id')
                    ->references('id')
                    ->on('internships')
                    ->onDelete('cascade');

                $table->foreign('created_by')
                    ->references('id')
                    ->on('users')
                    ->onDelete('set null');
            });
        }

        // 2. Add curriculum_version_id to tasks table
        Schema::table('tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('tasks', 'curriculum_version_id')) {
                $table->string('curriculum_version_id', 50)->nullable()->after('internship_id');
                $table->index('curriculum_version_id');
                $table->foreign('curriculum_version_id')
                    ->references('id')
                    ->on('curriculum_versions')
                    ->onDelete('cascade');
            }
        });

        // 3. Add curriculum_version_id to enrollments table
        Schema::table('enrollments', function (Blueprint $table) {
            if (!Schema::hasColumn('enrollments', 'curriculum_version_id')) {
                $table->string('curriculum_version_id', 50)->nullable()->after('internship_id');
                $table->index('curriculum_version_id');
                $table->foreign('curriculum_version_id')
                    ->references('id')
                    ->on('curriculum_versions')
                    ->onDelete('set null');
            }
        });

        // 4. Add curriculum_version_id to certificates table
        Schema::table('certificates', function (Blueprint $table) {
            if (!Schema::hasColumn('certificates', 'curriculum_version_id')) {
                $table->string('curriculum_version_id', 50)->nullable()->after('internship_id');
                $table->index('curriculum_version_id');
            }
        });

        // 5. Backfill existing 12+ programs into Version 1 baseline (Additive & Non-destructive)
        DB::transaction(function () {
            $internships = DB::table('internships')->get();

            foreach ($internships as $internship) {
                $versionId = 'cver_' . $internship->id . '_v1';
                $taskCount = DB::table('tasks')->where('internship_id', $internship->id)->count();
                $isPublished = ($internship->status ?? 'published') === 'published';

                // Insert or update Version 1 baseline
                DB::table('curriculum_versions')->updateOrInsert(
                    ['id' => $versionId],
                    [
                        'internship_id' => $internship->id,
                        'version_number' => 'v1.0.0',
                        'version_title' => 'Initial Curriculum Baseline',
                        'version_description' => "Initial accredited curriculum baseline comprising {$taskCount} practical assignments.",
                        'change_summary' => 'Baseline curriculum version established during InternProven platform redesign.',
                        'status' => $isPublished ? 'published' : 'draft',
                        'is_current' => $isPublished ? 1 : 0,
                        'created_by' => null,
                        'published_at' => $isPublished ? now() : null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );

                // Associate all existing tasks for this internship to Version 1
                DB::table('tasks')
                    ->where('internship_id', $internship->id)
                    ->whereNull('curriculum_version_id')
                    ->update(['curriculum_version_id' => $versionId]);

                // Associate all existing student enrollments to Version 1
                DB::table('enrollments')
                    ->where('internship_id', $internship->id)
                    ->whereNull('curriculum_version_id')
                    ->update(['curriculum_version_id' => $versionId]);

                // Associate all existing certificates to Version 1
                if (Schema::hasTable('certificates')) {
                    DB::table('certificates')
                        ->where('internship_id', $internship->id)
                        ->whereNull('curriculum_version_id')
                        ->update(['curriculum_version_id' => $versionId]);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            if (Schema::hasColumn('certificates', 'curriculum_version_id')) {
                $table->dropColumn('curriculum_version_id');
            }
        });

        Schema::table('enrollments', function (Blueprint $table) {
            if (Schema::hasColumn('enrollments', 'curriculum_version_id')) {
                $table->dropForeign(['curriculum_version_id']);
                $table->dropColumn('curriculum_version_id');
            }
        });

        Schema::table('tasks', function (Blueprint $table) {
            if (Schema::hasColumn('tasks', 'curriculum_version_id')) {
                $table->dropForeign(['curriculum_version_id']);
                $table->dropColumn('curriculum_version_id');
            }
        });

        Schema::dropIfExists('curriculum_versions');
    }
};
