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
        'description',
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
        return $this->belongsToMany(Usuario::class);
    }

    public function enfermedades()
    {
        return $this->belongsToMany(Enfermedad::class);
    }
}
