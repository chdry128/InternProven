<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Additive non-destructive migration to support InternProven Junior and educational metadata.
     */
    public function up(): void
    {
        Schema::table('internships', function (Blueprint $table) {
            if (!Schema::hasColumn('internships', 'academic_tier')) {
                $table->string('academic_tier', 50)->default('bachelor')->after('level');
            }
            if (!Schema::hasColumn('internships', 'status')) {
                $table->string('status', 20)->default('published')->after('academic_tier');
            }
            if (!Schema::hasColumn('internships', 'target_audience')) {
                $table->string('target_audience', 150)->nullable()->after('status');
            }
            if (!Schema::hasColumn('internships', 'curriculum_connections')) {
                $table->json('curriculum_connections')->nullable()->after('prerequisites');
            }
            if (!Schema::hasColumn('internships', 'final_project_title')) {
                $table->string('final_project_title', 255)->nullable()->after('curriculum_connections');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('internships', function (Blueprint $table) {
            $columnsToDrop = [];
            foreach (['academic_tier', 'status', 'target_audience', 'curriculum_connections', 'final_project_title'] as $column) {
                if (Schema::hasColumn('internships', $column)) {
                    $columnsToDrop[] = $column;
                }
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
