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
        // 1. Teacher Profiles (Ek Bilgiler ve Maaş)
        Schema::create('teacher_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('branch')->nullable(); // Branş: İngilizce, Matematik vs.
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->decimal('base_salary', 10, 2)->default(0); // Anlaşılan Aylık Maaş
            $table->string('iban')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Teacher Payments (Maaş Ödemeleri / Avanslar)
        Schema::create('teacher_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Ödemeyi alan öğretmen
            $table->decimal('amount', 10, 2);
            $table->date('payment_date');
            $table->string('description')->nullable(); // Maaş, Avans, Ek Ders vs.
            $table->enum('type', ['salary', 'advance', 'bonus'])->default('salary');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_payments');
        Schema::dropIfExists('teacher_profiles');
    }
};
