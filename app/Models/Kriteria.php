<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Model Kriteria — merepresentasikan kriteria penilaian dalam SPK (misal: Harga, Efektivitas).
 * Tabel: kriterias
 */
class Kriteria extends Model
{
    use HasFactory;

    protected $table = 'kriterias';

    /**
     * Kolom yang diizinkan untuk mass assignment.
     */
    protected $fillable = [
        'kode_kriteria',  // Kode unik kriteria (misal: C1, C2)
        'nama_kriteria',  // Nama kriteria (misal: Harga, Efektivitas)
        'atribut'         // Jenis atribut: 'benefit' atau 'cost'
    ];

    // Accessor: kompatibilitas mundur untuk akses $kriteria->jenis
    public function getJenisAttribute()
    {
        return $this->atribut;
    }

    // Mutator: kompatibilitas mundur untuk set $kriteria->jenis
    public function setJenisAttribute($value)
    {
        $this->attributes['atribut'] = $value;
    }

    /**
     * Relasi: Satu kriteria memiliki satu bobot hasil perhitungan AHP.
     */
    public function bobotKriteria()
    {
        return $this->hasOne(
            BobotKriteria::class,
            'kriteria_id'
        );
    }

    /**
     * Relasi: Satu kriteria memiliki banyak nilai performa dari berbagai alternatif.
     */
    public function nilaiAlternatif()
    {
        return $this->hasMany(
            NilaiAlternatif::class,
            'kriteria_id'
        );
    }

    /**
     * Relasi: Perbandingan berpasangan di mana kriteria ini sebagai kriteria pertama.
     */
    public function perbandinganPertama()
    {
        return $this->hasMany(
            PerbandinganKriteria::class,
            'kriteria_1'
        );
    }

    /**
     * Relasi: Perbandingan berpasangan di mana kriteria ini sebagai kriteria kedua.
     */
    public function perbandinganKedua()
    {
        return $this->hasMany(
            PerbandinganKriteria::class,
            'kriteria_2'
        );
    }
}