<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre',
        'ap_paterno',
        'ap_materno',
        'ci',
        'complemento',
        'emitido',
        'nacimiento',
        'celular',
        'genero',
        'procedencia',
        'profesion',
        'estado',
        'registro',

    ]; 
    public function medicamentos()
    {
        return $this->hasMany(Medicamento::class);
    }
    public function decesos()
    {
        return $this->hasMany(Deceso::class);
    }

    public function usuarios_Roles()
    {
        return $this->hasMany(Usuario_Rol::class,'usuarios_id');
    }

    public function historiales_clinicos()
    {
        return $this->hasMany(HistorialClinico::class);
    }
    public function consultas()
    {
        return $this->hasMany(Consulta::class);
    }
    // 
    public function prenatals()
    {
        return $this->hasMany(Prenatal::class);
    }

}
