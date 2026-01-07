<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // parent_id sütunu ekle, nullable
            $table->unsignedBigInteger('parent_id')->nullable()->after('id');

            // Foreign key, MySQL’de çalışır, SQLite’da ihmal edilir
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->foreign('parent_id')
                      ->references('id')
                      ->on('users')
                      ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->dropForeign(['parent_id']);
            }
            $table->dropColumn('parent_id');
        });
    }
};
