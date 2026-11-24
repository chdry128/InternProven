<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('curriculum_versions', function (Blueprint $table) {
            if (!Schema::hasColumn('curriculum_versions', 'batch_number')) {
                $table->unsignedInteger('batch_number')->default(1)->after('internship_id');
            }
            if (!Schema::hasColumn('curriculum_versions', 'batch_name')) {
                $table->string('batch_name', 64)->default('Batch 01')->after('batch_number');
            }
            if (!Schema::hasColumn('curriculum_versions', 'enrollment_status')) {
                $table->string('enrollment_status', 32)->default('open')->after('status'); // 'open', 'closed'
            }
        });

        // Backfill batch numbers and names for existing curriculum versions
        $internships = DB::table('internships')->get();
        foreach ($internships as $internship) {
            $versions = DB::table('curriculum_versions')
                ->where('internship_id', $internship->id)
                ->orderBy('created_at', 'asc')
                ->get();

            $batchIndex = 1;
            foreach ($versions as $ver) {
                $batchName = sprintf('Batch %02d', $batchIndex);
                $enrollmentStatus = ($ver->status === 'published' && $ver->is_current) ? 'open' : 'closed';

                DB::table('curriculum_versions')
                    ->where('id', $ver->id)
                    ->update([
                        'batch_number' => $batchIndex,
                        'batch_name' => $batchName,
                        'enrollment_status' => $enrollmentStatus,
                    ]);

                $batchIndex++;
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('curriculum_versions', function (Blueprint $table) {
            if (Schema::hasColumn('curriculum_versions', 'enrollment_status')) {
                $table->dropColumn('enrollment_status');
            }
            if (Schema::hasColumn('curriculum_versions', 'batch_name')) {
                $table->dropColumn('batch_name');
            }
            if (Schema::hasColumn('curriculum_versions', 'batch_number')) {
                $table->dropColumn('batch_number');
            }
        });
    }
};
