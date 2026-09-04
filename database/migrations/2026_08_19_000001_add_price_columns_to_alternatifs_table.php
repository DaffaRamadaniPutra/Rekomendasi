<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom informasi harga ke tabel alternatifs.
     * Semua kolom nullable agar data pestisida existing (A01-A65) tidak terpengaruh.
     */
    public function up(): void
    {
        Schema::table('alternatifs', function (Blueprint $table) {
            // Harga dalam Rupiah (integer, tanpa desimal). NULL = belum diisi admin.
            $table->unsignedBigInteger('harga')->nullable()->after('keterangan')
                  ->comment('Harga produk dalam Rupiah. NULL = belum tersedia.');

            // Ukuran kemasan produk (misal: 100, 250, 500, 1000)
            $table->decimal('ukuran_kemasan', 10, 2)->nullable()->after('harga')
                  ->comment('Volume/berat kemasan. Contoh: 100, 250.5');

            // Satuan kemasan (ml, L, g, kg, sachet)
            $table->string('satuan_kemasan', 20)->nullable()->after('ukuran_kemasan')
                  ->comment('Satuan kemasan. Contoh: ml, L, g, kg');

            // Tanggal terakhir data harga diperbarui oleh admin
            $table->date('tanggal_update_harga')->nullable()->after('satuan_kemasan')
                  ->comment('Tanggal terakhir harga diperbarui oleh administrator.');
        });
    }

    public function down(): void
    {
        Schema::table('alternatifs', function (Blueprint $table) {
            $table->dropColumn([
                'harga',
                'ukuran_kemasan',
                'satuan_kemasan',
                'tanggal_update_harga',
            ]);
        });
    }
};
