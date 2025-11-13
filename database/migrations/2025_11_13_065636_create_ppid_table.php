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
        Schema::create('ppid', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->string('nama');
            $table->enum('divisi', [
                'HPPH',
                'PPPS',
                'SDMO-D'
            ]);
            $table->enum('kategori_informasi', [
                'informasi_berkala',
                'informasi_tersedia_setiap_saat',
                'informasi_serta_merta'
            ]);
            $table->json('jenis_informasi')->nullable();
            $table->string('file_pdf')->nullable();
            $table->string('file_word')->nullable();
            $table->string('thumnail')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppid');
    }
};
