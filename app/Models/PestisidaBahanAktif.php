<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Model PestisidaBahanAktif — tabel pivot relasi antara alternatif pestisida dan bahan aktif.
 * Tabel: pestisida_bahan_aktif
 */
class PestisidaBahanAktif extends Model
{
    use HasFactory;

    protected $table = 'pestisida_bahan_aktif';

    protected $fillable = [
        'alternatif_id',
        'bahan_aktif_id',
        'konsentrasi'
    ];

    public function alternatif()
    {
        return $this->belongsTo(Alternatif::class, 'alternatif_id');
    }

    public function bahanAktif()
    {
        return $this->belongsTo(BahanAktif::class, 'bahan_aktif_id');
    }
}
