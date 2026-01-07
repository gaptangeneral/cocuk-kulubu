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
        Schema::create('meal_plan_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meal_plan_id')->constrained('weekly_meal_plans')->cascadeOnDelete();
            $table->enum('day_of_week', ['pazartesi', 'sali', 'carsamba', 'persembe', 'cuma', 'cumartesi', 'pazar']);
            $table->enum('meal_time', ['kahvalti', 'ogle', 'ikindi', 'aksam']);
            $table->foreignId('meal_item_id')->nullable()->constrained('meal_items')->nullOnDelete();
            $table->string('portion_note')->nullable();
            $table->integer('display_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
            
            // Allow multiple items per meal time (e.g. Soup + Main)
            $table->index(['meal_plan_id', 'day_of_week', 'meal_time']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meal_plan_details');
    }
};
