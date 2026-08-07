<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Model Alternatif — merepresentasikan data pestisida yang menjadi pilihan dalam SPK.
 * Tabel: alternatifs
 */
class Alternatif extends Model
{
    use HasFactory;

    protected $table = 'alternatifs';

    /**
     * Kolom yang diizinkan untuk mass assignment.
     */
    protected $fillable = [
        'kode_alternatif',       // Kode unik alternatif (misal: A1, A2)
        'nama_pestisida',        // Nama merek/produk pestisida
        'jenis_pestisida',       // Jenis pestisida (insektisida, fungisida, herbisida, dll.)
        'bahan_aktif',           // Kandungan bahan aktif pestisida
        'sasaran_hama_penyakit', // Target hama/penyakit (bisa lebih dari satu, dipisah koma)
        'produsen',              // Nama perusahaan produsen
        'dosis',                 // Dosis pemakaian
        'satuan',                // Satuan dosis (ml/L, g/L, dll.)
        'keterangan'             // Catatan tambahan (opsional)
    ];

    // Accessor: kompatibilitas mundur untuk akses $alternatif->nama_alternatif
    public function getNamaAlternatifAttribute()
    {
        return $this->nama_pestisida;
    }

    // Mutator: kompatibilitas mundur untuk set $alternatif->nama_alternatif
    public function setNamaAlternatifAttribute($value)
    {
        $this->attributes['nama_pestisida'] = $value;
    }

    // Accessor: kompatibilitas mundur untuk akses $alternatif->deskripsi
    public function getDeskripsiAttribute()
    {
        return $this->keterangan;
    }

    // Mutator: kompatibilitas mundur untuk set $alternatif->deskripsi
    public function setDeskripsiAttribute($value)
    {
        $this->attributes['keterangan'] = $value;
    }

    /**
     * Relasi: Satu alternatif memiliki banyak nilai performa terhadap kriteria.
     */
    public function nilaiAlternatif()
    {
        return $this->hasMany(
            NilaiAlternatif::class,
            'alternatif_id'
        );
    }
}