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
            // Check and add max_students (renaming capacity)
            if (!Schema::hasColumn('courses', 'max_students')) {
                if (Schema::hasColumn('courses', 'capacity')) {
                    $table->renameColumn('capacity', 'max_students');
                } else {
                    $table->integer('max_students')->nullable();
                }
            }
            
            // Add other columns if missing
            if (!Schema::hasColumn('courses', 'day_of_week')) {
                $table->enum('day_of_week', ['pazartesi', 'sali', 'carsamba', 'persembe', 'cuma', 'cumartesi', 'pazar'])->nullable();
            }
            
            if (!Schema::hasColumn('courses', 'start_time')) {
                 $table->time('start_time')->nullable();
            }
            
            if (!Schema::hasColumn('courses', 'end_time')) {
                 $table->time('end_time')->nullable();
            }
            
            if (!Schema::hasColumn('courses', 'instructor_id')) {
                 $table->foreignId('instructor_id')->nullable()->constrained('users')->nullOnDelete();
            }
            
            if (!Schema::hasColumn('courses', 'classroom_id')) {
                 $table->foreignId('classroom_id')->nullable()->constrained()->nullOnDelete();
            }
            
            if (!Schema::hasColumn('courses', 'start_date')) {
                 $table->date('start_date')->nullable();
            }
            
            if (!Schema::hasColumn('courses', 'end_date')) {
                 $table->date('end_date')->nullable();
            }
            
            if (!Schema::hasColumn('courses', 'is_recurring')) {
                 $table->boolean('is_recurring')->default(true);
            }
            
            if (!Schema::hasColumn('courses', 'status')) {
                 $table->enum('status', ['draft', 'published', 'completed', 'cancelled'])->default('draft');
            }
            if (!Schema::hasColumn('courses', 'price')) {
                 $table->decimal('price', 10, 2)->nullable();
            }

            if (!Schema::hasColumn('courses', 'age_range_min')) {
                 $table->integer('age_range_min')->nullable();
            }

            if (!Schema::hasColumn('courses', 'age_range_max')) {
                 $table->integer('age_range_max')->nullable();
            }
        });
    }

    public function down(): void
    {
        // No down needed as this is a fix migration, or we can drop added columns
    }
};
