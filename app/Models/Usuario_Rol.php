<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Auth\Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;




class Usuario_Rol extends Model implements AuthenticatableContract
{
    use HasFactory, Authenticatable;
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    protected $table = 'usuario_rols';

    protected $fillable = [
        'usuario',
        'password',
        'cargo',
        'registro',
        'estado',

        'usuarios_id',
        'roles_id',
        'institucions_id'
    ];

    public function institucion()
    {
        return $this->belongsTo(Institucions::class, 'institucions_id', 'id');
    }
    public function rol()
    {
        return $this->belongsTo(Roles::class,'roles_id','id');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuarios_id', 'id');
    }
    // test
    public function prenatals()
    {
        return $this->hasMany(Prenatal::class, 'registro', 'id');
    }

}




