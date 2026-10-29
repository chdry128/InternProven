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
        Schema::create('internships', function (Blueprint $table) {
            $table->string('id')->primary(); // e.g. 'int_fe_01'
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('discipline'); // e.g. 'Technology & Development'
            $table->enum('level', ['Beginner', 'Intermediate', 'Advanced'])->default('Beginner');
            $table->integer('total_tasks')->default(0);
            $table->string('estimated_duration')->default('4-6 weeks');
            $table->string('weekly_effort')->default('6-8 hrs/week');
            $table->text('description');
            $table->json('learning_outcomes')->nullable();
            $table->json('prerequisites')->nullable();
            $table->string('instructor_name');
            $table->string('instructor_title');
            $table->string('instructor_organization');
            $table->boolean('featured')->default(false);
            $table->boolean('recommended')->default(false);
            $table->string('next_task_title')->nullable();
            $table->string('next_task_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internships');
    }
};

