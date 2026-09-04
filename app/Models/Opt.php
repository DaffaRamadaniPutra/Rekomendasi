<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Model Opt — merepresentasikan data Organisme Pengganggu Tanaman (Hama & Penyakit).
 * Tabel: opts
 */
class Opt extends Model
{
    use HasFactory;

    protected $table = 'opts';

    protected $fillable = [
        'kode_opt',
        'nama_opt',
        'jenis_opt', // 'Hama' atau 'Penyakit'
        'deskripsi'
    ];

    /**
     * Relasi ke tabel pivot varietas_opt
     */
    public function varietasOpt()
    {
        return $this->hasMany(VarietasOpt::class, 'opt_id');
    }

    /**
     * Relasi many-to-many ke model VarietasPadi melalui tabel pivot varietas_opt
     */
    public function varietasPadis()
    {
        return $this->belongsToMany(VarietasPadi::class, 'varietas_opt', 'opt_id', 'varietas_id')
            ->withPivot('id', 'status', 'keterangan', 'sumber_referensi')
            ->withTimestamps();
    }

    /**
     * Relasi ke tabel pivot pestisida_opt
     */
    public function pestisidaOpt()
    {
        return $this->hasMany(PestisidaOpt::class, 'opt_id');
    }

    /**
     * Relasi many-to-many ke model Alternatif (Pestisida) melalui tabel pivot pestisida_opt
     */
    public function alternatifs()
    {
        return $this->belongsToMany(Alternatif::class, 'pestisida_opt', 'opt_id', 'alternatif_id')
            ->withPivot('id', 'keterangan')
            ->withTimestamps();
    }
}
