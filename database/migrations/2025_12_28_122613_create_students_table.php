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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('tc_no', 11)->unique();
            $table->string('full_name');
            $table->date('birth_date');
            $table->string('school_name')->nullable();
            $table->string('grade_level');
            $table->string('parent_name');
            $table->string('parent_phone');
            $table->text('address')->nullable();
            $table->decimal('total_fee', 10, 2)->nullable();
            $table->enum('payment_method', ['pesin', 'taksitli']);
            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
