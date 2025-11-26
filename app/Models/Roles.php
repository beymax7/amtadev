<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Roles extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre',
        'descripcion',
        'registro',
        'estado',
    ];

    public function usuarios_roles(){
        return $this->hasMany(Usuario_Rol::class, 'roles_id');
    }
}
