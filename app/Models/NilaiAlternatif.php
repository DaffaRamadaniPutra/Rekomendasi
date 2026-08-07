<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Model NilaiAlternatif — merepresentasikan matriks keputusan (nilai performa alternatif terhadap kriteria).
 * Tabel: nilai_alternatifs
 */
class NilaiAlternatif extends Model
{
    use HasFactory;

    protected $table = 'nilai_alternatifs';

    /**
     * Kolom yang diizinkan untuk mass assignment.
     */
    protected $fillable = [
        'alternatif_id', // FK ke tabel alternatifs
        'kriteria_id',   // FK ke tabel kriterias
        'nilai'          // Nilai numerik performa alternatif terhadap kriteria tersebut
    ];

    /**
     * Relasi: Setiap nilai alternatif terhubung ke satu alternatif (pestisida).
     */
    public function alternatif()
    {
        return $this->belongsTo(
            Alternatif::class,
            'alternatif_id'
        );
    }

    /**
     * Relasi: Setiap nilai alternatif terhubung ke satu kriteria.
     */
    public function kriteria()
    {
        return $this->belongsTo(
            Kriteria::class,
            'kriteria_id'
        );
    }
}