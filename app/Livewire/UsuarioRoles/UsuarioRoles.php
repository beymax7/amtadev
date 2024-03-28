<?php

namespace App\Livewire\UsuarioRoles;

use App\Models\Roles;
use App\Models\Usuario_Rol;
use Livewire\Component;
use Livewire\WithPagination;

class UsuarioRoles extends Component
{
    use WithPagination;
    // para la tabla order y buqueda
    public $search;
    public $sort = 'id';
    public $direction = 'desc';

    // para recuperar del modelo Rol
    public $rolesList;


    // para abrir el modal
    public $openCrear = false;

    public $usuario, $password, $cargo, $roles_id ='';

    // para ordenar la tabla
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

    public function mount()
    {
        $this->rolesList = Roles::all(); // Asigna los roles a la variable $rolesList
    }

    // para resetear la tabla al momento de crear
    public function resetForm()
    {
        $this->reset([
            'usuario', 'password', 'cargo', 'roles_id', 'openCrear'
        ]);
    }

    public function render()
    {
        $rols = Usuario_Rol::where('usuario', 'like', '%' . $this->search . '%')
            ->orWhere('cargo', 'like', '%' . $this->search . '%')
            ->orderBy($this->sort, $this->direction)
            ->paginate(3);
        return view('livewire.usuario-roles.usuario-roles', compact('rols'));
    }
}
