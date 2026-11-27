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
        if (!Schema::hasTable('certificate_settings')) {
            Schema::create('certificate_settings', function (Blueprint $table) {
                $table->id();
                $table->string('issuer_name')->default('InternProven');
                $table->string('tagline_text')->default('Real Experience. Verified Skills.');
                $table->string('motto_text')->default('Your Skills. Our Commitment.');
                $table->string('footer_motto')->default('LEARN • BUILD • GROW');
                $table->string('signatory_name')->default('Authorized Signatory');
                $table->string('signatory_designation')->default('Founder & CEO, InternProven');
                $table->string('signature_image_path')->nullable();
                $table->string('verify_display_url')->default('www.internproven.in/verify');
                $table->boolean('use_global_signatory')->default(true);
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
        Schema::dropIfExists('certificate_settings');
    }
};
