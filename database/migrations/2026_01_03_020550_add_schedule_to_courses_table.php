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
        Schema::table('courses', function (Blueprint $table) {
            // Rename capacity to max_students
            $table->renameColumn('capacity', 'max_students');

            // Add new schedule columns
            $table->enum('day_of_week', ['pazartesi', 'sali', 'carsamba', 'persembe', 'cuma', 'cumartesi', 'pazar'])->nullable()->after('max_students');
            $table->time('start_time')->nullable()->after('day_of_week');
            $table->time('end_time')->nullable()->after('start_time');
            $table->integer('duration_minutes')->nullable()->after('end_time'); 
            
            $table->foreignId('instructor_id')->nullable()->after('duration_minutes')->constrained('users')->nullOnDelete();
            $table->foreignId('classroom_id')->nullable()->after('instructor_id')->constrained()->nullOnDelete();
            
            $table->date('start_date')->nullable()->after('classroom_id');
            $table->date('end_date')->nullable()->after('start_date');
            
            $table->boolean('is_recurring')->default(true)->after('end_date');
            $table->enum('status', ['draft', 'published', 'completed', 'cancelled'])->default('draft')->after('is_recurring');

            // Indexes for performance
            $table->index(['day_of_week', 'start_time']);
            $table->index(['instructor_id', 'day_of_week', 'start_time'], 'instr_schedule_index');
            $table->index(['classroom_id', 'day_of_week', 'start_time'], 'room_schedule_index');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropIndex('instr_schedule_index');
            $table->dropIndex('room_schedule_index');
            $table->dropIndex(['day_of_week', 'start_time']);

            $table->dropForeign(['instructor_id']);
            $table->dropForeign(['classroom_id']);

            $table->dropColumn([
                'day_of_week', 'start_time', 'end_time', 'duration_minutes',
                'instructor_id', 'classroom_id', 'start_date', 'end_date',
                'is_recurring', 'status'
            ]);

            $table->renameColumn('max_students', 'capacity');
        });
    }
};
