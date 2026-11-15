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
        // 1. Submissions compound indexes
        Schema::table('submissions', function (Blueprint $table) {
            $table->index(['user_id', 'status'], 'submissions_user_id_status_index');
            $table->index(['task_id', 'status'], 'submissions_task_id_status_index');
        });

        // 2. Enrollments compound indexes
        Schema::table('enrollments', function (Blueprint $table) {
            $table->index(['user_id', 'status'], 'enrollments_user_id_status_index');
            $table->index(['internship_id', 'status'], 'enrollments_internship_id_status_index');
        });

        // 3. Notifications index & read_at timestamp support
        Schema::table('notifications', function (Blueprint $table) {
            if (!Schema::hasColumn('notifications', 'read_at')) {
                $table->timestamp('read_at')->nullable()->after('is_read');
            }
            $table->index(['user_id', 'read_at'], 'notifications_user_id_read_at_index');
            $table->index(['user_id', 'is_read'], 'notifications_user_id_is_read_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropIndex('submissions_user_id_status_index');
            $table->dropIndex('submissions_task_id_status_index');
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropIndex('enrollments_user_id_status_index');
            $table->dropIndex('enrollments_internship_id_status_index');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('notifications_user_id_read_at_index');
            $table->dropIndex('notifications_user_id_is_read_index');
            if (Schema::hasColumn('notifications', 'read_at')) {
                $table->dropColumn('read_at');
            }
        });
    }
};

