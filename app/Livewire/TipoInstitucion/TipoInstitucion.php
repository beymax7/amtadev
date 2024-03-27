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
    public $nombre, $descripcion, $estado, $registro, $openCrear = false, $openEditar = false;

    public $instEdit = [
        'nombre' => '',
        'descripcion' => '',
        'registro' => '',
        'estado' => '',
    ];

    public $instEditId = [
        'nombre' => '',
        'descripcion' => '',
        'registro' => '',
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
        $this->reset(['nombre', 'descripcion', 'estado', 'registro', 'openCrear']);
    }

    public function mount()
    {
        $this->instituciones = Tipos_institucions::all();
    }

    public function save()
    {
        Tipos_institucions::create([
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'registro' => Auth::user()->usuario,
            'estado' => $this->estado,

        ]);
        $this->reset(['nombre', 'descripcion', 'registro', 'estado', 'openCrear']);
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
        $this->instEdit['registro'] = $insts->registro;
        $this->instEdit['estado'] = $insts->estado;
    }

    public function update()
    {
        $inst = Tipos_institucions::find($this->instEditId);
        $inst->update([
            'nombre' => $this->instEdit['nombre'],
            'descripcion' => $this->instEdit['descripcion'],
            'estado' => $this->instEdit['estado'],
            'registro' => $this->instEdit['registro'],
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
