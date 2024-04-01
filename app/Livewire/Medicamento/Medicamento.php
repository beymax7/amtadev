<?php

namespace App\Livewire\Medicamento;

use App\Models\Medicamento as ModelsMedicamento;
use App\Models\TipoMedicamento;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Medicamento extends Component
{
    // para la tabla order y buqueda
    public $search;
    public $sort = 'id';
    public $direction = 'desc';

    public $openCrear = false;
    public $nombre, $fecha_ingreso, $fecha_vencimiento, $cantidad_inicial, $lote, $fabricante,
        $estado, $tipo_medicamento_id = '', $usuario_id = '', $medicamento, $medic, $med, $usuario, $registro, $tipomeds;

    public function order($sort)
    {

        if ($this->sort == $sort) {
            if ($this->direction === 'desc') {
                $this->direction = 'asc';
            } else {
                $this->direction = 'desc';
            }
        } else {
            $this->sort = $sort;
            $this->direction = 'desc';
        }
    }

    public function save()
    {
        $estadoInt = ($this->estado === 'Activo') ? 1 : 2;

        ModelsMedicamento::create([
            'nombre' => $this->nombre,
            'fecha_ingreso' => $this->fecha_ingreso,
            'fecha_vencimiento' => $this->fecha_vencimiento,
            'cantidad_inicial' => $this->cantidad_inicial,
            'lote' => $this->lote,
            'fabricante' => $this->fabricante,
            'estado' => $estadoInt, // Utiliza $estadoInt en lugar de $this->estado
            'registro' => Auth::user()->usuario,
            // usuario
            'usuario_id' => $this->usuario_id,
            // medicamento
            'tipo_medicamento_id' => $this->tipo_medicamento_id,
        ]);

        // Reinicia solo los campos que se actualizaron durante la creación del medicamento
        $this->reset([
            'nombre', 'fecha_ingreso', 'fecha_vencimiento', 'cantidad_inicial',
            'lote', 'fabricante', 'estado', 'tipo_medicamento_id', 'usuario_id', 'openCrear'
        ]);

        // Vuelve a cargar los medicamentos después de guardar uno nuevo
        $this->med = ModelsMedicamento::all();
    }

    // para resetear la tabla al momento de crear
    public function resetForm()
    {
        $this->reset([
            'nombre', 'fecha_ingreso', 'fecha_vencimiento', 'cantidad_inicial',
            'lote', 'fabricante', 'estado', 'tipo_medicamento_id', 'usuario_id', 'openCrear'
        ]);
    }

    public function mount()
    {
        $this->med = ModelsMedicamento::all();
        $this->tipomeds = TipoMedicamento::all();
        $this->usuario = Usuario::all();
    }

    public function render()
    {
        $medicaments = ModelsMedicamento::where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('fabricante', 'like', '%' . $this->search . '%')
            ->orderBy($this->sort, $this->direction)
            ->paginate(5);
        return view('livewire.medicamento.medicamento', compact('medicaments'));
    }
}
