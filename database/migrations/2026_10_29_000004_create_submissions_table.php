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
        Schema::create('submissions', function (Blueprint $table) {
            $table->string('id')->primary(); // e.g. 'sub_1'
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('task_id');
            $table->foreign('task_id')->references('id')->on('tasks')->onDelete('cascade');
            $table->string('internship_id');
            $table->foreign('internship_id')->references('id')->on('internships')->onDelete('cascade');
            $table->enum('status', ['submitted', 'under_review', 'revision_requested', 'approved'])->default('submitted');
            $table->string('submission_type');
            $table->json('submission_payload')->nullable();
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('reviewer_name')->nullable();
            $table->string('reviewer_role')->nullable();
            $table->text('general_notes')->nullable();
            $table->boolean('revision_required')->default(false);
            $table->text('revision_instructions')->nullable();
            $table->json('rubric_scores')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};

