<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Model PerbandinganKriteria — menyimpan hasil input perbandingan berpasangan kriteria AHP dari admin/pakar.
 * Tabel: perbandingan_kriterias
 */
class PerbandinganKriteria extends Model
{
    use HasFactory;

    protected $table = 'perbandingan_kriterias';

    /**
     * Kolom yang diizinkan untuk mass assignment.
     */
    protected $fillable = [
        'kriteria_1', // FK ke tabel kriterias (Kriteria Pertama)
        'kriteria_2', // FK ke tabel kriterias (Kriteria Kedua)
        'nilai'       // Nilai skala Saaty perbandingan (1-9)
    ];

    /**
     * Relasi: Mengarah ke kriteria pertama yang dibandingkan.
     */
    public function kriteriaPertama()
    {
        return $this->belongsTo(
            Kriteria::class,
            'kriteria_1'
        );
    }

    /**
     * Relasi: Mengarah ke kriteria kedua yang dibandingkan.
     */
    public function kriteriaKedua()
    {
        return $this->belongsTo(
            Kriteria::class,
            'kriteria_2'
        );
    }
}