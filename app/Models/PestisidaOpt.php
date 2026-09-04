<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Model PestisidaOpt — tabel pivot relasi antara alternatif pestisida dan sasaran OPT.
 * Tabel: pestisida_opt
 */
class PestisidaOpt extends Model
{
    use HasFactory;

    protected $table = 'pestisida_opt';

    protected $fillable = [
        'alternatif_id',
        'opt_id',
        'keterangan'
    ];

    public function alternatif()
    {
        return $this->belongsTo(Alternatif::class, 'alternatif_id');
    }

    public function opt()
    {
        return $this->belongsTo(Opt::class, 'opt_id');
    }
}
