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
        'keterangan',            // Catatan tambahan (opsional)
        // Informasi Harga (nullable — diisi oleh admin)
        'harga',                 // Harga produk dalam Rupiah (integer, tanpa desimal)
        'ukuran_kemasan',        // Ukuran kemasan (misal: 100, 250)
        'satuan_kemasan',        // Satuan kemasan (ml, L, g, kg)
        'tanggal_update_harga',  // Tanggal terakhir harga diperbarui
    ];

    /**
     * Konversi tipe kolom otomatis.
     */
    protected $casts = [
        'harga'               => 'integer',
        'ukuran_kemasan'      => 'float',
        'tanggal_update_harga'=> 'date',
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

    /**
     * Relasi ke tabel pivot pestisida_opt
     */
    public function pestisidaOpt()
    {
        return $this->hasMany(
            PestisidaOpt::class,
            'alternatif_id'
        );
    }

    /**
     * Relasi many-to-many ke model Opt melalui tabel pivot pestisida_opt
     */
    public function opts()
    {
        return $this->belongsToMany(
            Opt::class,
            'pestisida_opt',
            'alternatif_id',
            'opt_id'
        )->withPivot('id', 'keterangan')->withTimestamps();
    }

    /**
     * Relasi ke tabel pivot pestisida_bahan_aktif
     */
    public function pestisidaBahanAktif()
    {
        return $this->hasMany(
            PestisidaBahanAktif::class,
            'alternatif_id'
        );
    }

    /**
     * Relasi many-to-many ke model BahanAktif melalui tabel pivot pestisida_bahan_aktif
     */
    public function bahanAktifs()
    {
        return $this->belongsToMany(
            BahanAktif::class,
            'pestisida_bahan_aktif',
            'alternatif_id',
            'bahan_aktif_id'
        )->withPivot('id', 'konsentrasi')->withTimestamps();
    }
}