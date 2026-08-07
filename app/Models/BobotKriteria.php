<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Model BobotKriteria — menyimpan hasil bobot prioritas kriteria dari perhitungan AHP admin/pakar.
 * Tabel: bobot_kriterias
 */
class BobotKriteria extends Model
{
    use HasFactory;

    protected $table = 'bobot_kriterias';

    /**
     * Kolom yang diizinkan untuk mass assignment.
     */
    protected $fillable = [
        'kriteria_id', // FK ke tabel kriterias
        'bobot'        // Nilai bobot hasil AHP (0.0 - 1.0)
    ];

    /**
     * Relasi: Setiap bobot terkait dengan satu kriteria.
     */
    public function kriteria()
    {
        return $this->belongsTo(
            Kriteria::class,
            'kriteria_id'
        );
    }
}