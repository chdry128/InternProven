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
        Schema::table('internships', function (Blueprint $table) {
            if (!Schema::hasColumn('internships', 'enrollment_fee')) {
                $table->decimal('enrollment_fee', 10, 2)->default(0.00)->after('level');
            }
            if (!Schema::hasColumn('internships', 'currency')) {
                $table->string('currency', 10)->default('NPR')->after('enrollment_fee');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('internships', function (Blueprint $table) {
            if (Schema::hasColumn('internships', 'currency')) {
                $table->dropColumn('currency');
            }
            if (Schema::hasColumn('internships', 'enrollment_fee')) {
                $table->dropColumn('enrollment_fee');
            }
        });
    }
};

