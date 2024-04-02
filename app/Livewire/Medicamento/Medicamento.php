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

        $this->validate([
            'nombre' => 'required|string|max:100',
            'fecha_ingreso' => 'required|date|before_or_equal:today', // La fecha de ingreso debe ser menor o igual a la fecha actual
            'fecha_vencimiento' => 'required|date|after_or_equal:fecha_ingreso', // La fecha de vencimiento debe ser mayor o igual a la fecha de ingreso
            'cantidad_inicial' => 'required|integer|min:1',
            'lote' => 'required|string|max:50',
            'fabricante' => 'required|string|max:100',
            'estado' => 'required|boolean',
            'tipo_medicamento_id' => 'required|exists:tipo_medicamento,id',
            'usuario_id' => 'required|exists:usuarios,id',
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no debe tener más de 100 caracteres.',
            'fecha_ingreso.required' => 'La fecha de ingreso es obligatoria.',
            'fecha_ingreso.date' => 'La fecha de ingreso debe ser una fecha válida.',
            'fecha_ingreso.before_or_equal' => 'La fecha de ingreso no puede ser posterior a la fecha actual.',
            'fecha_vencimiento.required' => 'La fecha de vencimiento es obligatoria.',
            'fecha_vencimiento.date' => 'La fecha de vencimiento debe ser una fecha válida.',
            'fecha_vencimiento.after_or_equal' => 'La fecha de vencimiento debe ser posterior o igual a la fecha de ingreso.',
            'cantidad_inicial.required' => 'La cantidad inicial es obligatoria.',
            'cantidad_inicial.integer' => 'La cantidad inicial debe ser un número entero.',
            'cantidad_inicial.min' => 'La cantidad inicial debe ser al menos 1.',
            'lote.required' => 'El número de lote es obligatorio.',
            'lote.max' => 'El número de lote no debe tener más de 50 caracteres.',
            'fabricante.required' => 'El fabricante es obligatorio.',
            'fabricante.max' => 'El fabricante no debe tener más de 100 caracteres.',
            'estado.required' => 'El estado es obligatorio.',
            'tipo_medicamento_id.required' => 'El tipo de medicamento es obligatorio.',
            'tipo_medicamento_id.exists' => 'El tipo de medicamento seleccionado no es válido.',
            'usuario_id.required' => 'El usuario es obligatorio.',
            'usuario_id.exists' => 'El usuario seleccionado no es válido.',
        ]);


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
        $this->resetValidation();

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
