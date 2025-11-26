<?php

namespace App\Livewire\TipoMedicamento;

use App\Models\TipoMedicamento as ModelsTipoMedicamento;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class TipoMedicamento extends Component
{
    use WithPagination;
    // propiedades
    public $openCrear = false;
    public $openEditar = false;
    public $nombre, $descripcion, $estado;
    public $medicamento;

    // para editar
    public $medEdit = [
        'nombre' => '',
        'descripcion' => '',
        'estado' => ''

    ];
    public $tipoMed;

    // propiedades para buscar
    public $search;
    public $sort = 'id';
    public $direction = 'desc';

    public $medEditId = [
        'nombre' => '',
        'descripcion' => '',
        'estado' => ''
    ];

    // para resetear la tabla al momento de crear
    public function resetForm()
    {
        $this->resetValidation();
        $this->reset(['nombre', 'descripcion', 'estado', 'openCrear']);
    }

    public function resetMoldal()
    {
        $this->resetValidation();
        $this->reset(['openEditar']);
    }

    public function mount()
    {
        $this->tipoMed = ModelsTipoMedicamento::all();
    }

    public function save()
    {
        $this->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'required|string|max:250',
            'estado' => 'required|boolean',
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no debe tener más de 100 caracteres.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.max' => 'La descripción no debe tener más de 250 caracteres.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.boolean' => 'El estado debe ser un valor booleano (true o false).',
        ]);

        // Obtener el usuario autenticado
        $user = Auth::user()->id;

        // Crear un nuevo registro en la tabla ModelsTipoMedicamento
        ModelsTipoMedicamento::create(
            $this->only('nombre', 'descripcion', 'estado') + ['registro' => $user->usuario]
        );
        $this->reset(['nombre', 'descripcion', 'openCrear', 'estado']);
        $this->tipoMed = ModelsTipoMedicamento::all();
    }

    public function edit($medId)
    {
        $this->openEditar = true;

        // para update
        $this->medEditId = $medId;

        $med = ModelsTipoMedicamento::find($medId);
        $this->medEdit['nombre'] = $med->nombre;
        $this->medEdit['descripcion'] = $med->descripcion;
        $this->medEdit['estado'] = ($med->estado == 1) ? 'Activo' : 'Inactivo';
    }

    public function update()
    {

        $this->validate([
            'medEdit.nombre' => 'required|string|max:100',
            'medEdit.descripcion' => 'required|string|max:250',
            'medEdit.estado' => 'required|boolean',
        ], [
            'medEdit.nombre.required' => 'El nombre es obligatorio.',
            'medEdit.nombre.max' => 'El nombre no debe tener más de 100 caracteres.',
            'medEdit.descripcion.required' => 'La descripción es obligatoria.',
            'medEdit.descripcion.max' => 'La descripción no debe tener más de 250 caracteres.',
            'medEdit.estado.required' => 'El estado es obligatorio.',
            'medEdit.estado.boolean' => 'El estado debe ser un valor booleano (true o false).',
        ]);


        $estadoInt = ($this->medEdit['estado'] === 'Activo') ? 1 : 2;

        $medic = ModelsTipoMedicamento::find($this->medEditId);
        $medic->update([
            'nombre' => $this->medEdit['nombre'],
            'descripcion' => $this->medEdit['descripcion'],
            'estado' => $estadoInt,
        ]);

        $this->reset(['medEditId', 'medEdit', 'openEditar']);
        $this->medicamento = ModelsTipoMedicamento::all();
    }

    public function destroy($medId)
    {
        $medic = ModelsTipoMedicamento::find($medId);
        $medic->delete();
        $this->medicamento = ModelsTipoMedicamento::all();
    }

    // ordenan la tabla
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

    // para resetear la paginacion
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $tipoMedics = ModelsTipoMedicamento::where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('descripcion', 'like', '%' . $this->search . '%')
            ->orderBy($this->sort, $this->direction)
            ->paginate(10);
        return view('livewire.tipo-medicamento.tipo-medicamento', compact('tipoMedics'));
    }
}
