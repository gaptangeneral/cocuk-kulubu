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
        Schema::create('classroom_availability', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained('classrooms')->cascadeOnDelete();
            $table->enum('day_of_week', ['pazartesi', 'sali', 'carsamba', 'persembe', 'cuma', 'cumartesi', 'pazar']);
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('is_reserved')->default(false);
            $table->string('reserved_by')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['classroom_id', 'day_of_week', 'start_time', 'end_time'], 'classroom_avail_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classroom_availability');
    }
};
