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
        Schema::table('students', function (Blueprint $table) {
            // Eğer sütun zaten varsa hata vermemesi için kontrol ekleyebilirsin ama 
            // hata mesajına göre sütun kesinlikle yok.
            // total_fee sütunundan sonraya ekle.
            $table->integer('installment_count')->nullable()->default(1)->after('total_fee');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('installment_count');
        });
    }
};
