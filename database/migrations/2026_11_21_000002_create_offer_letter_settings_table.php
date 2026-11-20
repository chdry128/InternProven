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
        if (!Schema::hasTable('offer_letter_settings')) {
            Schema::create('offer_letter_settings', function (Blueprint $table) {
                $table->id();
                $table->string('issuer_name')->default('InternProven');
                $table->string('signatory_name')->default('Admissions & Academic Board');
                $table->string('signatory_designation')->default('Program Coordinator');
                $table->string('official_email')->default('admissions@internproven.in');
                $table->string('contact_phone')->nullable()->default('+977-1-4790000');
                $table->string('company_address')->default('Kathmandu, Nepal');
                $table->string('website_url')->default('https://internproven.in');
                $table->string('signature_image_path')->nullable();
                $table->string('stamp_image_path')->nullable();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offer_letter_settings');
    }
};
