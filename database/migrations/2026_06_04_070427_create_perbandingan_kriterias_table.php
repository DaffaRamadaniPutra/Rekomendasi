<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perbandingan_kriterias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria_1')->constrained('kriterias')->onDelete('cascade');
            $table->foreignId('kriteria_2')->constrained('kriterias')->onDelete('cascade');
            $table->decimal('nilai', 10, 4);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perbandingan_kriterias');
    }
};