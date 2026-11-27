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
        if (Schema::hasTable('certificate_settings')) {
            Schema::table('certificate_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('certificate_settings', 'signature_scale')) {
                    $table->unsignedSmallInteger('signature_scale')->default(110)->after('signature_image_path');
                }
                if (!Schema::hasColumn('certificate_settings', 'signature_ink')) {
                    $table->string('signature_ink', 20)->default('navy')->after('signature_scale');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('certificate_settings')) {
            Schema::table('certificate_settings', function (Blueprint $table) {
                $table->dropColumn(['signature_scale', 'signature_ink']);
            });
        }
    }
};
