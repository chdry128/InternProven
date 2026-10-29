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
        Schema::create('certificates', function (Blueprint $table) {
            $table->string('id')->primary(); // e.g. 'cert_1'
            $table->string('credential_id')->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('internship_id');
            $table->foreign('internship_id')->references('id')->on('internships')->onDelete('cascade');
            $table->string('program_title');
            $table->string('discipline');
            $table->string('student_name');
            $table->date('issued_date');
            $table->integer('total_hours_completed')->default(40);
            $table->json('skills_demonstrated')->nullable();
            $table->string('instructor_name');
            $table->string('instructor_title');
            $table->string('verification_url');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};

