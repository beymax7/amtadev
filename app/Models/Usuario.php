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
    public function usuarios_Roles()
    {
        return $this->hasMany(Usuario_Rol::class, 'usuarios_id');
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

    //query scopes
    public function scopeFilter($query, $filters )
    {
        $query->when($filters['fromDate'] ?? null, function($query, $fromDate){
            $query->where('created_at', '>=', $fromDate);
        })->when($filters['toDate'] ?? null, function($query, $toDate){
            $query->where('created_at', '<=', $toDate);
        });
    } 

}
