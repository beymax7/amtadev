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
        'nombre' => '',
        'descripcion' => '',
        'estado' => '',
    ];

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
        // validacion
        $this->validate([
            'nombre' => ['required', 'min:3', 'max:50', 'regex:/^[A-ZÁÉÍÓÚÑ][A-ZÁÉÍÓÚÑ\s]*$/'],
            'descripcion' => ['required', 'min:5', 'max:100', 'regex:/^[A-ZÁÉÍÓÚÑ][A-ZÁÉÍÓÚÑ\s]*$/'],
        ], [
            'nombre.*' => 'Ingrese un nombre válido.',
            'descripcion.*' => 'Ingrese una descripción válida.',
        ]);

        $estadoInt = ($this->estado === 'Activo') ? 0 : 1;

        ModelsRoles::create(
            $this->only(['nombre', 'descripcion', 'estado' => 0,])
                + ['registro' => Auth::user()->usuario]
        );
        $this->reset(['nombre', 'descripcion', 'openCrear']);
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
    }

    public function update()
    {
        // validacion
        $this->validate([
            'rolEdit.nombre' => ['required', 'min:3', 'max:50', 'regex:/^[A-ZÁÉÍÓÚÑ][A-ZÁÉÍÓÚÑ\s]*$/'],
            'rolEdit.descripcion' => ['required', 'min:5', 'max:100', 'regex:/^[A-ZÁÉÍÓÚÑ][A-ZÁÉÍÓÚÑ\s]*$/'],
        ], [
            'rolEdit.nombre.*' => 'Ingrese un nombre válido.',
            'rolEdit.descripcion.*' => 'Ingrese una descripción válida.',
        ]);

        $rol = ModelsRoles::find($this->rolEditId);
        $rol->update([
            'nombre' => $this->rolEdit['nombre'],
            'descripcion' => $this->rolEdit['descripcion'],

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
