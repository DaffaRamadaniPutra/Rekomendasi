<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Model VarietasPadi — merepresentasikan data varietas tanaman padi.
 * Tabel: varietas_padis
 */
class VarietasPadi extends Model
{
    use HasFactory;

    protected $table = 'varietas_padis';

    protected $fillable = [
        'kode_varietas',
        'nama_varietas',
        'keterangan'
    ];

    /**
     * Relasi ke tabel pivot varietas_opt (detail relasi OPT beserta statusnya)
     */
    public function varietasOpt()
    {
        return $this->hasMany(VarietasOpt::class, 'varietas_id');
    }

    /**
     * Relasi many-to-many ke model Opt melalui tabel pivot varietas_opt
     */
    public function opts()
    {
        return $this->belongsToMany(Opt::class, 'varietas_opt', 'varietas_id', 'opt_id')
            ->withPivot('id', 'status', 'keterangan', 'sumber_referensi')
            ->withTimestamps();
    }
}
