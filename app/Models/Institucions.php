<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Institucions extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre',
        'direccion',
        'telefono',
        'red',
        'registro',
        'estado',
        'tipos_institucions_id'
    ];

    public function tipo_institucion(){
        return $this->belongsTo(Tipos_Institucions::class);
    }

    public function usuarios_roles()
    {
        return $this->hasMany(Usuario_Rol::class, 'institucions_id', 'id');
    }
}
