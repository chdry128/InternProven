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
        Schema::create('tasks', function (Blueprint $table) {
            $table->string('id')->primary(); // e.g. 'task_fe_06'
            $table->string('internship_id');
            $table->foreign('internship_id')->references('id')->on('internships')->onDelete('cascade');
            $table->integer('task_number');
            $table->string('title');
            $table->text('short_description');
            $table->longText('instructions');
            $table->text('background_context')->nullable();
            $table->string('estimated_hours')->default('4-6 hours');
            $table->integer('due_in_days')->nullable();
            $table->date('due_date')->nullable();
            $table->string('submission_type'); // 'code', 'github_url', 'file_upload', 'written_answer', 'spreadsheet', 'cybersecurity_report'
            $table->json('submission_config')->nullable();
            $table->json('deliverables')->nullable();
            $table->json('rubric')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};

