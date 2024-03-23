<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicamento extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre',
        'fecha_ingreso',
        'fecha_vencimiento',
        'cantidad_inicial',
        'lote',
        'fabricante',
        'estado',
        'tipo_medicamento_id',
        'usuario_id'
    ];
    public function tipoMedicamento()
    {
        return $this->belongsTo(TipoMedicamento::class);
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }


}
