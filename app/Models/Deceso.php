<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deceso extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'prestador',
        'motivo',
        'fecha_deceso',
        'registro',
        'estado',
        
        'usuario_id'
    ];
    public function usuario(){
        return $this->belongsToMany(Usuario::class);
    }
}
