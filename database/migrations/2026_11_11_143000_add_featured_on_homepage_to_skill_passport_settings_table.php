<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('skill_passport_settings', function (Blueprint $table) {
            $table->boolean('featured_on_homepage')->default(false)->after('public_profile_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('skill_passport_settings', function (Blueprint $table) {
            $table->dropColumn('featured_on_homepage');
        });
    }
};

