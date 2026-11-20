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
        Schema::create('offer_letters', function (Blueprint $table) {
            $table->string('id')->primary(); // e.g., 'ol_01hp...'
            $table->string('letter_number')->unique(); // e.g., 'IP-OFR-2026-A8K29D'
            $table->string('verification_token', 64)->unique();
            $table->foreignId('enrollment_id')->unique()->constrained('enrollments')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('internship_id');
            $table->foreign('internship_id')->references('id')->on('internships')->onDelete('cascade');

            // Snapshot student & program details at the exact moment of issuance
            $table->string('student_name');
            $table->string('student_email');
            $table->string('internship_title');
            $table->string('discipline')->nullable();
            $table->string('academic_category')->nullable();
            $table->string('position_title')->nullable()->default('Practical Intern & Research Trainee');
            $table->string('estimated_duration')->nullable();
            $table->string('weekly_effort')->nullable();
            $table->date('issue_date');
            $table->date('start_date');
            $table->date('expected_completion_date')->nullable();

            // Institutional & Signatory Snapshot
            $table->string('issuer_name')->default('InternProven');
            $table->string('signatory_name')->default('Admissions & Academic Board');
            $table->string('signatory_designation')->default('Program Coordinator');

            // Secure private storage file path
            $table->string('file_path')->nullable();

            // Lifecycle status
            $table->enum('status', ['active', 'revoked'])->default('active');
            $table->text('revocation_reason')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->foreignId('revoked_by')->nullable()->constrained('users')->nullOnDelete();

            // Transactional email delivery tracking
            $table->enum('email_status', ['pending', 'sent', 'failed'])->default('pending');
            $table->timestamp('email_sent_at')->nullable();
            $table->text('email_error')->nullable();
            $table->integer('email_retry_count')->default(0);

            $table->timestamps();

            // High performance indexes
            $table->index(['user_id', 'status']);
            $table->index(['internship_id']);
            $table->index('letter_number');
            $table->index('verification_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offer_letters');
    }
};
