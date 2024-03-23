<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistorialClinico extends Model
{
    use HasFactory;

    protected $fillable = [
        'personales',
        'familiares',
        'alergias',
        'medicamentos_actuales',
        'enfermedades_previas',
        'examenes_realizados',
        'resultado_examenes',
        'notas_adicionales',
        'estado',
        'registro',

        'usuario_id'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
}
