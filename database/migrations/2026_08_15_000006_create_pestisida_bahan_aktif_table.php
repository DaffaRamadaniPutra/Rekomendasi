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
        Schema::create('pestisida_bahan_aktif', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alternatif_id')->constrained('alternatifs')->onDelete('cascade');
            $table->foreignId('bahan_aktif_id')->constrained('bahan_aktifs')->onDelete('cascade');
            $table->string('konsentrasi')->nullable(); // e.g. 100 g/l, 50 g/l, 250 EC
            $table->timestamps();

            $table->unique(['alternatif_id', 'bahan_aktif_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pestisida_bahan_aktif');
    }
};
