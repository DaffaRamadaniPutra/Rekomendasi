<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Model VarietasOpt — tabel pivot relasi antara varietas padi dan OPT beserta status ketahanan/kerentanan.
 * Tabel: varietas_opt
 */
class VarietasOpt extends Model
{
    use HasFactory;

    protected $table = 'varietas_opt';

    protected $fillable = [
        'varietas_id',
        'opt_id',
        'status', // 'rentan', 'dapat terserang', 'dilaporkan terserang', 'agak tahan', 'tahan'
        'keterangan',
        'sumber_referensi'
    ];

    public function varietasPadi()
    {
        return $this->belongsTo(VarietasPadi::class, 'varietas_id');
    }

    public function opt()
    {
        return $this->belongsTo(Opt::class, 'opt_id');
    }
}
