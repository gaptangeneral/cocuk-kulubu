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
        // 1. Classrooms
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('capacity')->default(20);
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Courses
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('age_range_min');
            $table->integer('age_range_max');
            $table->integer('capacity')->default(15);
            $table->timestamps();
            $table->softDeletes();
        });

        // 3. Competencies (Kazanımlar)
        Schema::create('competencies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('framework')->nullable(); // MEB, Montessori etc.
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // 4. Sessions (Ders Oturumları)
        Schema::create('course_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('instructor_id')->constrained('users')->onDelete('cascade'); // Assuming users table has instructors
            $table->foreignId('classroom_id')->constrained()->onDelete('cascade');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->enum('status', ['scheduled', 'completed', 'cancelled'])->default('scheduled');
            $table->string('topic_taught')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // 5. Observations (Gözlemler)
        Schema::create('observations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('course_sessions')->onDelete('cascade');
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('competency_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('rating')->nullable(); // 1-5 scale
            $table->json('media_urls')->nullable(); // Stores file paths for photos/videos
            $table->text('private_note')->nullable(); // For teachers/admins only
            $table->text('public_note')->nullable(); // Visible to parents
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('observations');
        Schema::dropIfExists('course_sessions');
        Schema::dropIfExists('competencies');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('classrooms');
    }
};
