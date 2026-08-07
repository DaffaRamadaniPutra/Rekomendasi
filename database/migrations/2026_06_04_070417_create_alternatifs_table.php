<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alternatifs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_alternatif')->unique();
            $table->string('nama_pestisida');
            $table->string('jenis_pestisida'); // e.g. Insektisida, Fungisida, Herbisida
            $table->string('bahan_aktif');
            $table->string('sasaran_hama_penyakit'); // Comma-separated or simple text, e.g. "Penggerek Batang, Wereng"
            $table->string('produsen');
            $table->string('dosis');
            $table->string('satuan'); // e.g. ml/l, g/l, kg/ha
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alternatifs');
    }
};