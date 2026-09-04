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
        Schema::create('varietas_opt', function (Blueprint $table) {
            $table->id();
            $table->foreignId('varietas_id')->constrained('varietas_padis')->onDelete('cascade');
            $table->foreignId('opt_id')->constrained('opts')->onDelete('cascade');
            $table->string('status')->default('dapat terserang'); // dapat terserang, dilaporkan terserang, rentan, agak tahan, tahan
            $table->text('keterangan')->nullable();
            $table->string('sumber_referensi')->nullable();
            $table->timestamps();

            $table->unique(['varietas_id', 'opt_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('varietas_opt');
    }
};
