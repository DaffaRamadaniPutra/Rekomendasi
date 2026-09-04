<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Model BahanAktif — merepresentasikan data master bahan aktif pestisida.
 * Tabel: bahan_aktifs
 */
class BahanAktif extends Model
{
    use HasFactory;

    protected $table = 'bahan_aktifs';

    protected $fillable = [
        'kode_bahan_aktif',
        'nama_bahan_aktif',
        'keterangan'
    ];

    /**
     * Relasi ke tabel pivot pestisida_bahan_aktif
     */
    public function pestisidaBahanAktif()
    {
        return $this->hasMany(PestisidaBahanAktif::class, 'bahan_aktif_id');
    }

    /**
     * Relasi many-to-many ke model Alternatif
     */
    public function alternatifs()
    {
        return $this->belongsToMany(Alternatif::class, 'pestisida_bahan_aktif', 'bahan_aktif_id', 'alternatif_id')
            ->withPivot('id', 'konsentrasi')
            ->withTimestamps();
    }
}
