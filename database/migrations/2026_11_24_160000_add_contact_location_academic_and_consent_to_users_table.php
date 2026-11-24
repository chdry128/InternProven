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
        Schema::table('users', function (Blueprint $table) {
            $table->string('whatsapp_number', 50)->nullable()->after('contact_number');
            $table->string('country', 100)->nullable()->after('location');
            $table->string('country_code', 10)->nullable()->after('country');
            $table->string('state_province', 100)->nullable()->after('country_code');
            $table->string('city', 100)->nullable()->after('state_province');
            $table->string('current_year', 100)->nullable()->after('degree');
            $table->boolean('whatsapp_marketing_consent')->default(false)->after('skills');
            $table->timestamp('whatsapp_marketing_consent_at')->nullable()->after('whatsapp_marketing_consent');
            $table->string('whatsapp_marketing_consent_version', 20)->nullable()->after('whatsapp_marketing_consent_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp_number',
                'country',
                'country_code',
                'state_province',
                'city',
                'current_year',
                'whatsapp_marketing_consent',
                'whatsapp_marketing_consent_at',
                'whatsapp_marketing_consent_version',
            ]);
        });
    }
};
