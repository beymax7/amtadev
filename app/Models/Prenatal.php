<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prenatal extends Model
{
    use HasFactory;

    protected $fillable = [
        'control_prenatal',
        'parto_establecimiento',
        'parto_domicilio',
        'control_nacido',
        'control_madre',
        'deceso_nacido',
        'deceso_madre',
        'ref_cont',
        'prevencion',
        'fecha_consulta',
        'observaciones',
        'estado',
        'registrado',
        'usuario_id'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
}
