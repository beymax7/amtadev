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
    // 
    public $nombre;
    public $descripcion;
    public $estado;
    public $roles;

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
        // Validación
        $this->validate([
            'nombre' => ['required', 'min:3', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'descripcion' => ['required', 'min:5', 'max:100', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
        ], [
            'nombre.*' => 'Ingrese un nombre válido.',
            'descripcion.*' => 'Ingrese una descripción válida.',
        ]);

        $estadoInt = ($this->estado === 'Activo') ? 1 : 0;
        // Guardar datos en mayúsculas
        ModelsRoles::create([
            'nombre' => strtoupper($this->nombre),
            'descripcion' => strtoupper($this->descripcion),
            'estado' => 1,
            'registro' => Auth::user()->id,
        ]);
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
            'rolEdit.nombre' => ['required', 'min:3', 'max:20' ,'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'rolEdit.descripcion' => ['required', 'min:5', 'max:100' ,'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
        ], [
            'rolEdit.nombre.*' => 'Ingrese un nombre válido.',
            'rolEdit.descripcion.*' => 'Ingrese una descripción válida.',
        ]);

        // Convertir valores a mayúsculas antes de actualizar
        $this->rolEdit['nombre'] = strtoupper($this->rolEdit['nombre']);
        $this->rolEdit['descripcion'] = strtoupper($this->rolEdit['descripcion']);

        $rol = ModelsRoles::find($this->rolEditId);
        $rol->update([
            'nombre' => $this->rolEdit['nombre'],
            'descripcion' => $this->rolEdit['descripcion'],

        ]);

        $this->reset(['rolEditId', 'rolEdit', 'openEditar']);
        $this->roles = ModelsRoles::all();
    }

    public function destroy($instId)
    {
        $inst = ModelsRoles::where('id', $instId)->update(['estado' => '0']);
        $this->roles = ModelsRoles::all();
    }

    public function reingresar($instId)
    {

        $inst = ModelsRoles::where('id', $instId)->update(['estado' => '1']);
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
