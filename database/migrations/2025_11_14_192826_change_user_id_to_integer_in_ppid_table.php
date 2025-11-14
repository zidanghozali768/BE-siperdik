<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ppid', function (Blueprint $table) {
            // Hapus kolom user_id lama
            $table->dropColumn('user_id');
        });
        
        Schema::table('ppid', function (Blueprint $table) {
            // Tambahkan user_id baru sebagai nullable foreign key
            $table->foreignId('user_id')
                  ->nullable()  // ← TAMBAHKAN NULLABLE
                  ->after('id')
                  ->constrained('users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('ppid', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
        
        Schema::table('ppid', function (Blueprint $table) {
            $table->string('user_id')->nullable();
        });
    }
};
