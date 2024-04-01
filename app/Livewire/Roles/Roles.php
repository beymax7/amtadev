<?php

namespace App\Livewire\Roles;

use App\Models\Roles as ModelsRoles;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Roles extends Component
{
    use WithPagination;
    public $openCrear = false;
    public $openEditar = false;
    // propiedades para buscar
    public $search;
    public $sort = 'id';
    public $direction = 'desc';
    public $roles;


    public $nombre, $descripcion, $estado;
    
    public $rolEdit = [
        'nombre' => '',
        'descripcion' => '',
        'estado' => '',

    ];

    public $rolEditId = [
        'nombre' =>'',
        'descripcion' =>'',
        'estado' =>'',
    ];

    public function resetForm()
    {
        $this->reset(['nombre', 'descripcion', 'estado', 'openCrear']);
    }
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

    public function mount()
    {
        $this->roles = ModelsRoles::all();
    }

    // Resetear la paginación cuando se actualiza la búsqueda
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function save()
    {
        ModelsRoles::create(
            $this->only(['nombre', 'descripcion', 'estado'])
            + ['registro' => Auth::user()->usuario]
        );
        $this->reset(['nombre', 'descripcion', 'openCrear', 'estado']);
        $this->roles = ModelsRoles::all();
    }

    public function edit($rolId)
    {
        $this->openEditar = true;

        // para update
        $this->rolEditId = $rolId;

        $rol = ModelsRoles::find($rolId);
        $this->rolEdit['nombre'] = $rol->nombre;
        $this->rolEdit['descripcion'] = $rol->descripcion;
        $this->rolEdit['estado'] = $rol->estado;
    }

    public function update()
    {
        $rol = ModelsRoles::find($this->rolEditId);
        $rol->update([
            'nombre' => $this->rolEdit['nombre'],
            'descripcion' => $this->rolEdit['descripcion'],
            'estado' => $this->rolEdit['estado'],
        ]);

        $this->reset(['rolEditId', 'rolEdit', 'openEditar']);
        $this->roles = ModelsRoles::all();
    }

    public function destroy($rolId)
    {
        $medic = ModelsRoles::find($rolId);
        $medic->delete();
        $this->roles = ModelsRoles::all();
    }

    public function render()
    {
        $rols = ModelsRoles::where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('descripcion', 'like', '%' . $this->search . '%')
            ->orderBy($this->sort, $this->direction)
            ->paginate(6);
        return view('livewire.roles.roles', compact('rols'));
    }
}
