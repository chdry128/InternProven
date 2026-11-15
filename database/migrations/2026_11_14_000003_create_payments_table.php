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
        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->string('payment_reference')->unique();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('internship_id');
                $table->foreign('internship_id')->references('id')->on('internships')->onDelete('cascade');
                $table->decimal('amount', 10, 2);
                $table->string('currency', 10)->default('NPR');
                $table->string('provider', 50)->default('manual_qr');
                $table->string('transaction_id')->nullable();
                $table->date('payment_date')->nullable();
                $table->string('payment_screenshot_path')->nullable();
                $table->enum('status', ['pending', 'under_review', 'approved', 'rejected'])->default('pending');
                $table->text('admin_note')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('verified_at')->nullable();
                $table->json('resubmission_history')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'internship_id']);
                $table->index(['status', 'created_at']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

