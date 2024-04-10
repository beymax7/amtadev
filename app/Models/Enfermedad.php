<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enfermedad extends Model
{
    protected $table = 'enfermedades'; // Aquí especificas el nombre de la tabla correcto
    use HasFactory;
    protected $fillable = [
        'nombre',
        'descripcion',
        'diagnostico',
        'tratamiento',
        'nota',
        'estado',
    ];
    public function consultas(){
        return $this->belongsToMany(Consulta::class, 'consultas_enfermedades', 'con_id','enf_id');
    }
}
