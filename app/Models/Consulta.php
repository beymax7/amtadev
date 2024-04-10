<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    use HasFactory;

    protected $fillable = [
        'consulta',
        'repetida',
        'descripcion',
        'tipo_consulta',
        'sintomas',
        'diagnostico',
        'tratamiento',
        'receta',
        'estado',
        'registrado',
        'usuario_id'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    public function enfermedades()
    {
        return $this->belongsToMany(Enfermedad::class, 'consultas_enfermedades', 'con_id', 'enf_id');
    }
}
