<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tipos_institucions extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre',
        'descripcion',
        'registro',
        'estado'
    ];

    public function instituciones()
    {
        return $this->hasMany(Institucions::class);
    }
}
