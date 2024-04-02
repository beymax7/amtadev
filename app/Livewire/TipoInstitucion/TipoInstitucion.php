<?php

namespace App\Livewire\TipoInstitucion;

use App\Models\Tipos_institucions;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class TipoInstitucion extends Component
{

    // Resetear la paginación cuando se actualiza la búsqueda
    public function updatingSearch()
    {
        $this->resetPage();
    }

    use WithPagination;
    // propiedades para buscar
    public $search;
    public $sort = 'id';
    public $direction = 'desc';
    public $instituciones;

    // varialble para el modal crear
    public $nombre, $descripcion, $estado, $openCrear = false, $openEditar = false;

    public $instEdit = [
        'nombre' => '',
        'descripcion' => '',
        'estado' => '',
    ];

    public $instEditId = [
        'nombre' => '',
        'descripcion' => '',
        'estado' => '',
    ];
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
        $this->instituciones = Tipos_institucions::all();
    }

    public function save()
    {
        $this->validate([
            'nombre' => 'required|max:100',
            'descripcion' => 'required|string|max:250',
            'estado' => 'required|boolean',
        ],);

        $estadoInt = ($this->estado === 'Activo') ? 1 : 2;

        Tipos_institucions::create([
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'registro' => Auth::user()->usuario,
            'estado' => $estadoInt, // El valor mapeado

        ]);
        $this->reset(['nombre', 'descripcion', 'estado', 'openCrear']);
        $this->instituciones = Tipos_institucions::all();
    }

    public function edit($instId)
    {
        $this->openEditar = true;

        // para update
        $this->instEditId = $instId;

        $insts = Tipos_institucions::find($instId);
        $this->instEdit['nombre'] = $insts->nombre;
        $this->instEdit['descripcion'] = $insts->descripcion;
        $this->instEdit['estado'] = ($insts->estado == 1) ? 'Activo' : 'Inactivo';
    }

    public function update()
    {   
        $this->validate([
            'instEdit.nombre' => 'required|max:100',
            'instEdit.descripcion' => 'required|string|max:250',
            'instEdit.estado' => 'required|in:Activo,Inactivo',
        ], [
            'instEdit.nombre.required' => 'Este campo nombre es obligatorio',
            'instEdit.descripcion.required' => 'Este campo descripción es obligatorio',
            'instEdit.estado.required' => 'Este campo estado es obligatorio',
        ],);
        

        $estadoInt = ($this->instEdit['estado'] === 'Activo') ? 1 : 2;

        $inst = Tipos_institucions::find($this->instEditId);
        $inst->update([
            'nombre' => $this->instEdit['nombre'],
            'descripcion' => $this->instEdit['descripcion'],
            'estado' => $estadoInt,
        ]);

        $this->reset(['instEditId', 'instEdit', 'openEditar']);
        $this->instituciones = Tipos_institucions::all();

    }

    public function destroy($instId)
    {
        $inst = Tipos_institucions::find($instId);
        $inst->delete();
        $this->instituciones = Tipos_institucions::all();
    }

    public function render()
    {
        $tipoinst = Tipos_institucions::where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('descripcion', 'like', '%' . $this->search . '%')
            ->orderBy($this->sort, $this->direction)
            ->paginate(3);
        return view('livewire.tipo-institucion.tipo-institucion', compact('tipoinst'));
    }
}
