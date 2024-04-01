<?php

namespace App\Livewire\Usuarios;

use App\Models\Institucions;
use App\Models\Roles;
use App\Models\User;
use App\Models\Usuario_Rol;
use App\Models\Usuario;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Usuarios extends Component
{
    use WithPagination;
    public $openCrear = false;
    public $openEditar = false;
    public $usuario;
    // para la tabla order y buqueda
    public $search;
    public $sort = 'id';
    public $direction = 'desc';

    public $usuEdit = [
        'nombre' => '',
        'ap_paterno' => '',
        'ap_materno' => '',
        'ci' => '',
        'complemento' => '',
        'nacimiento' => '',
        'celular' => '',
        'genero' => '',
        'profesion' => '',
        'name' => '',
        'email' => '',
        'password' => '',
        'estado' => '',
        'cargo' => '',
    ];
    public $usuEditId = [
        'nombre' => '',
        'ap_paterno' => '',
        'ap_materno' => '',
        'ci' => '',
        'complemento' => '',
        'nacimiento' => '',
        'celular' => '',
        'genero' => '',
        'profesion' => '',
        'name' => '',
        'email' => '',
        'password' => '',
        'estado' => '',
        'cargo' => '',
    ];
    public $user;
    public $nombre, $ap_paterno, $ap_materno, $ci, $complemento, $nacimiento, $celular,
        $genero, $profesion, $name, $email, $password, $registro, $estado, $cargo, $rols, $roles_id = '', $roles,
        $inst, $institucions_id = '', $institucion_id;

    // para resetear la tabla al momento de crear
    public function resetForm()
    {
        $this->reset([
            'nombre', 'ap_paterno', 'openCrear', 'ap_materno', 'ci', 'complemento', 'nacimiento', 'celular',
            'genero', 'profesion', 'name', 'email', 'password', 'estado', 'cargo', 'roles_id', 'institucions_id'
        ]);
    }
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

    public function save()
    {
        // Mapear el valor del género
        $generoInt = ($this->genero === 'Masculino') ? 1 : 2;
        $estadoInt = ($this->estado === 'Activo') ? 1 : 2;

        $usuario = Usuario::create([
            'nombre' => $this->nombre,
            'ap_paterno' => $this->ap_paterno,
            'ap_materno' => $this->ap_materno,
            'ci' => $this->ci,
            'complemento' => $this->complemento,
            'nacimiento' => $this->nacimiento,
            'celular' => $this->celular,
            'genero' => $generoInt, // Usar el valor mapeado
            'estado' => $estadoInt, // El valor mapeado
            'profesion' => $this->profesion,
            'registro' => Auth::user()->usuario,
        ]);


        Usuario_Rol::create([
            'usuario' => $this->name,
            'password' => bcrypt($this->password),
            // cargo
            'cargo' => $this->cargo,
            'registro' => Auth::user()->usuario, //////
            // 'estado' => true,
            'usuarios_id' => $usuario->id,
            // rol
            'roles_id' => $this->roles_id,
            // intitucion
            'institucions_id' => $this->institucions_id,
        ]);

        // Resetear los valores del formulario después de guardar
        $this->reset([
            'nombre', 'ap_paterno', 'ap_materno', 'ci', 'complemento',
            'nacimiento', 'celular', 'genero', 'profesion', 'openCrear',
            'name', 'email', 'password', 'estado', 'cargo', 'roles_id', 'institucions_id'
        ]);

        // Actualizar la lista de usuarios después de guardar
        $this->user = Usuario::all();
    }

    // para resetear la paginacion
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function edit($usuId)
    {
        $this->openEditar = true;

        // para update
        $this->usuEditId = $usuId;

        // Obtener el usuario para editar
        $usuario = Usuario::find($usuId);

        $this->usuEdit['nombre'] = $usuario->nombre;
        $this->usuEdit['ap_paterno'] = $usuario->ap_paterno;
        $this->usuEdit['ap_materno'] = $usuario->ap_materno;
        $this->usuEdit['ci'] = $usuario->ci;
        $this->usuEdit['complemento'] = $usuario->complemento;
        $this->usuEdit['nacimiento'] = $usuario->nacimiento;
        $this->usuEdit['celular'] = $usuario->celular;
        $this->usuEdit['genero'] = ($usuario->genero == 1) ? 'Masculino' : 'Femenino';
        $this->usuEdit['estado'] = ($usuario->estado == 1) ? 'Activo' : 'Inactivo';
        $this->usuEdit['profesion'] = $usuario->profesion;


        // Obtener el registro de Usuario_Rol asociado al usuario
        $usuarioRol = Usuario_Rol::where('usuarios_id', $usuId)->first();
        if ($usuarioRol) {
            // Asignar los valores a usuEdit, incluyendo roles_id
            $this->usuEdit['name'] = $usuarioRol->usuario;
            $this->usuEdit['password'] = substr($usuarioRol->password, 0, 7);
            $this->usuEdit['cargo'] = $usuarioRol->cargo;
            $this->usuEdit['roles_id'] = $usuarioRol->roles_id; // Asignar el valor de roles_id
            $this->usuEdit['institucions_id'] = $usuarioRol->institucions_id; // Asignar el valor de roles_id
        }
    }




    public function update()
    {
        // Buscar el usuario por su ID
        $usuario = Usuario::find($this->usuEditId);

        // Verificar si el usuario existe
        if ($usuario) {
            // Mapear el género de cadena a entero
            $generoInt = ($this->usuEdit['genero'] === 'Masculino') ? 1 : 2;
            $estadoInt = ($this->usuEdit['estado'] === 'Activo') ? 1 : 2;

            // Actualizar los datos del usuario
            $usuario->update([
                'nombre' => $this->usuEdit['nombre'],
                'ap_paterno' => $this->usuEdit['ap_paterno'],
                'ap_materno' => $this->usuEdit['ap_materno'],
                'ci' => $this->usuEdit['ci'],
                'complemento' => $this->usuEdit['complemento'],
                'nacimiento' => $this->usuEdit['nacimiento'],
                'celular' => $this->usuEdit['celular'],
                'genero' => $generoInt,
                'estado' => $estadoInt,
                'profesion' => $this->usuEdit['profesion']
            ]);

            // Actualizar o crear el registro en Usuario_Rol
            Usuario_Rol::updateOrCreate(
                ['usuarios_id' => $this->usuEditId], // Condición de búsqueda
                [ // Datos a actualizar o crear
                    'usuario' => $this->usuEdit['name'],
                    'password' => bcrypt($this->usuEdit['password']),
                    'cargo' => $this->usuEdit['cargo'],
                    'roles_id' => $this->usuEdit['roles_id'], // Asignar el valor de roles_id
                    'institucions_id' => $this->usuEdit['institucions_id'] // Asignar el valor de roles_id
                ]
            );

            // Resetear los valores del formulario y la variable de control
            $this->reset(['usuEditId', 'usuEdit', 'openEditar']);
        }
    }




    public function destroy($usuId)
    {
        $usuario = Usuario::find($usuId);
        if ($usuario) {
            // Verificar si el usuario tiene una relación con un registro de usuario
            if ($usuario->user) {
                $usuario->user->delete(); // Eliminar el registro de usuario
            }
            $usuario->delete(); // Eliminar el usuario de la tabla usuarios
        }

        $this->usuario = Usuario::all();
    }

    public function mount()
    {
        $this->user = User::all();
        $this->rols = Roles::all();
        $this->inst = Institucions::all();
    }

    public function render()
    {
        $usuarios = Usuario::where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('ap_paterno', 'like', '%' . $this->search . '%')
            ->orWhere('ap_materno', 'like', '%' . $this->search . '%')
            ->orWhere('ci', 'like', '%' . $this->search . '%')
            ->orderBy($this->sort, $this->direction)
            ->paginate(5);
        return view('livewire.usuarios.usuarios', compact('usuarios'));
    }
}
