<?php

namespace App\Livewire\Usuarios;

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
        'password' => ''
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
        'password' => ''
    ];
    public $user;
    public $nombre, $ap_paterno, $ap_materno, $ci, $complemento, $nacimiento, $celular,
        $genero, $profesion, $name, $email, $password;

    // para resetear la tabla al momento de crear
    public function resetForm()
    {
        $this->reset([
            'nombre', 'ap_paterno', 'openCrear', 'ap_materno', 'ci', 'complemento', 'nacimiento', 'celular',
            'genero', 'profesion', 'name', 'email', 'password'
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

        $usuario = Usuario::create([
            'nombre' => $this->nombre,
            'ap_paterno' => $this->ap_paterno,
            'ap_materno' => $this->ap_materno,
            'ci' => $this->ci,
            'complemento' => $this->complemento,
            'nacimiento' => $this->nacimiento,
            'celular' => $this->celular,
            'genero' => $generoInt, // Usar el valor mapeado
            'profesion' => $this->profesion
        ]);


        Usuario_Rol::create([
            'usuario' => $this->name,
            'password' => bcrypt($this->password),
            // cargo
            'cargo' => null,
            'registro' => Auth::user()->usuario,
            'estado' => true,
            'usuarios_id' => $usuario->id,
            // rol
            'roles_id' => null,
            // intitucion
            'institucions_id' => null,
        ]);

        // Crear un nuevo usuario con los datos del formulario


        // resetear paginacion
        $this->resetPage();
        // Resetear los valores del formulario después de guardar
        $this->reset([
            'nombre', 'ap_paterno', 'ap_materno', 'ci', 'complemento',
            'nacimiento', 'celular', 'genero', 'profesion', 'openCrear',
            'name', 'email', 'password'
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

        // Obtener el usuario para editar
        $usuario = Usuario::find($usuId);

        if ($usuario) {
            // Asignar los valores del usuario a las propiedades de usuEdit
            $this->usuEditId = $usuId;
            $this->usuEdit['nombre'] = $usuario->nombre;
            $this->usuEdit['ap_paterno'] = $usuario->ap_paterno;
            $this->usuEdit['ap_materno'] = $usuario->ap_materno;
            $this->usuEdit['ci'] = $usuario->ci;
            $this->usuEdit['complemento'] = $usuario->complemento;
            $this->usuEdit['nacimiento'] = $usuario->nacimiento;
            $this->usuEdit['celular'] = $usuario->celular;
            $this->usuEdit['genero'] = ($usuario->genero == 1) ? 'Masculino' : 'Femenino';
            $this->usuEdit['profesion'] = $usuario->profesion;

            // Obtener el usuario correspondiente al modelo User
            $user = $usuario->user;

            if ($user) {
                // Asignar los valores del usuario del modelo User a las propiedades de usuEdit
                $this->usuEdit['name'] = $user->name;
                $this->usuEdit['email'] = $user->email;
                // La contraseña no debería asignarse aquí por razones de seguridad
                $this->usuEdit['password'] = $user->password;
            }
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
                'profesion' => $this->usuEdit['profesion']
            ]);

            // Verificar si el usuario tiene una relación con un registro de usuario
            if ($usuario->user) {
                // Obtener el usuario correspondiente en la tabla User
                $user = $usuario->user;

                // Actualizar los datos del usuario en la tabla User
                $user->update([
                    'name' => $this->usuEdit['name'],
                    'email' => $this->usuEdit['email'],
                ]);

                // Actualizar la contraseña solo si se proporciona una nueva contraseña
                if (!empty($this->usuEdit['password'])) {
                    $user->update([
                        'password' => bcrypt($this->usuEdit['password']),
                    ]);
                }
            }

            // Resetear los valores del formulario y la variable de control
            $this->reset(['usuEditId', 'usuEdit', 'openEditar']);
            // Actualizar la lista de usuarios después de guardar
            $this->user = Usuario::all();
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
