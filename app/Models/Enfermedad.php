<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enfermedad extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre',
        'descripcion',
        'diagnostico',
        'tratamiento',
        'nota',
        'estado',
    ];
    public function usuarios(){
        return $this->belongsToMany(Usuario::class);
    }
}
