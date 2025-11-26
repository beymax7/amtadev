<?php

namespace App\Livewire\Usuarios;

use App\Models\Institucions;
use App\Models\Roles;
use App\Models\User;
use App\Models\Usuario_Rol;
use App\Models\Usuario;
use Carbon\Carbon;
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
        'emitido' => '',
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
        'emitido' => '',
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
        $inst, $institucions_id = '', $institucion_id, $emitido;

    public $rolId;

    // para resetear la tabla al momento de crear
    public function resetForm()
    {
        $this->resetValidation();
        $this->reset([
            'nombre', 'ap_paterno', 'openCrear', 'ap_materno', 'ci', 'complemento', 'emitido', 'nacimiento', 'celular',
            'genero', 'profesion', 'name', 'email', 'password', 'cargo', 'roles_id', 'institucions_id'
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
        // validaicon
        $this->validate([                               
            'nombre' => ['required', 'min:3', 'max:20' ,'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'ap_paterno' => ['required', 'min:3', 'max:20' ,'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'ap_materno' => ['required', 'min:3', 'max:20' ,'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'ci' => 'required|numeric|digits_between:6,7',
            'emitido' => 'required',
            'complemento' => ['nullable','min:2', 'max:2', 'regex:/^[0-9][a-zA-ZÁÉÍÓÚÑáéíóúñ]$/'],
            'nacimiento' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $edad = Carbon::now()->diff(Carbon::createFromFormat('Y-m-d', $value))->y;
                    if ($edad < 1 || $edad > 70) {
                        $fail('Ingrese una fecha válida .');
                    }
                }
            ],
            'celular' => 'required|numeric|digits:8',
            'profesion' => ['required', 'min:5', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'cargo' => ['required', 'min:5', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'genero' => 'required',
            'name' => ['required', 'min:3', 'max:20'],
            // 'email' => ['email'],
            'password' => [
                'required',
                // 'min:8',
                // 'max:20',
                // 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/'
            ],

            'roles_id' => 'required',
            'institucions_id' => 'required',
        ], [
            'nombre.*' => 'Ingrese un nombre válido.',
            'ap_paterno.*' => 'Ingrese un apellido válido.',
            'ap_materno.*' => 'Ingrese un apellido válido.',
            'ci.*' => 'Ingrese un CI válido',
            'emitido.*' => 'Seleccione una opción.',
            'complemento.*' => 'Complemento no es válido.',
            'nacimiento.*' => 'La fecha no es válida.',
            'celular.*' => 'Número no válido.',
            'profesion.*' => 'Ingrese una profesión.',
            'genero.*' => 'Seleccione una opción.',
            'name.*' => 'Ingrese un Usuario.',
            'email.*' => 'Ingrese un gmail.',
            'password.*' => 'Contraseña no es validad.',
            'cargo.*' => 'Ingrese un Cargo.',
            'roles_id.*' => 'Seleccione una opción.',
            'institucions_id.*' => 'Seleccione una opción.',
        ]);

        // Mapear el valor del género
        $generoInt = ($this->genero === 'MASCULINO') ? 1 : 0;
        $estadoInt = ($this->estado === 'Activo') ? 1 : 0;

        $usuario = Usuario::create([
            'nombre' => mb_strtoupper($this->nombre, 'UTF-8'),
            'ap_paterno' => mb_strtoupper($this->ap_paterno, 'UTF-8'),
            'ap_materno' => mb_strtoupper($this->ap_materno, 'UTF-8'),
            'ci' => $this->ci,
            'complemento' => mb_strtoupper($this->complemento, 'UTF-8'),
            'emitido' => $this->emitido,
            'nacimiento' => $this->nacimiento,
            'celular' => $this->celular,
            'genero' => $generoInt, // Usar el valor mapeado
            'estado' => 1, // El valor mapeado
            'profesion' => mb_strtoupper($this->profesion, 'UTF-8'),
            'registro' => Auth::user()->id,
        ]);


        Usuario_Rol::create([
            'usuario' => $this->name,
            'password' => bcrypt($this->password),
            // cargo
            'cargo' => mb_strtoupper($this->cargo, 'UTF-8'),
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
            'name', 'email', 'password', 'cargo', 'emitido', 'roles_id', 'institucions_id'
        ]);

        // Actualizar la lista de usuarios después de guardar
        // Volver a realizar la consulta para obtener los usuarios actualizados
        $this->user = Usuario::whereHas('usuarios_Roles', function ($query) {
            $query->where('roles_id', 1);
        })->get();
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
        $this->usuEdit['emitido'] = $usuario->emitido;
        $this->usuEdit['nacimiento'] = $usuario->nacimiento;
        $this->usuEdit['celular'] = $usuario->celular;
        $this->usuEdit['genero'] = ($usuario->genero == 1) ? 'MASCULINO' : 'FEMENINO';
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

        // Validaciones
        $this->validate([
            'usuEdit.nombre' => ['required', 'min:3', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'usuEdit.ap_paterno' => ['required', 'min:3', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'usuEdit.ap_materno' => ['required', 'min:3', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'usuEdit.ci' => 'required|numeric|digits_between:6,7',
            'usuEdit.emitido' => ['required', 'min:2', 'max:2',],
            'usuEdit.complemento' => ['nullable','min:2', 'max:2', 'regex:/^[0-9][a-zA-ZÁÉÍÓÚÑáéíóúñ]$/'],
            'usuEdit.nacimiento' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $edad = Carbon::now()->diff(Carbon::createFromFormat('Y-m-d', $value))->y;
                    if ($edad < 1 || $edad > 70) {
                        $fail('Ingrese una fecha válida.');
                    }
                }
            ],
            'usuEdit.celular' => 'required|numeric|digits:8',
            'usuEdit.profesion' => ['required', 'min:5', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'usuEdit.cargo' => ['required', 'min:5', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'usuEdit.genero' => 'required',
            'usuEdit.name' => ['required', 'min:3', 'max:20'],
            // 'usuEdit.email' => ['required', 'email'],
            // 'usuEdit.password' => [
            //     'nullable',
                // 'min:8',
                // 'max:20',
                // 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/'
            // ],
            
            'usuEdit.roles_id' => 'required',
            'usuEdit.institucions_id' => 'required',
        ], [
            'usuEdit.nombre.*' => 'Ingrese un nombre válido.',
            'usuEdit.ap_paterno.*' => 'Ingrese un apellido válido.',
            'usuEdit.ap_materno.*' => 'Ingrese un apellido válido.',
            'usuEdit.ci.*' => 'Ingrese un CI válido.',
            'usuEdit.emitido.*' => 'Seleccione una opción.',
            'usuEdit.complemento.*' => 'Complemento no es válido.',
            'usuEdit.nacimiento.*' => 'La fecha no es válida.',
            'usuEdit.celular.*' => 'Número no válido.',
            'usuEdit.profesion.*' => 'Ingrese una profesión.',
            'usuEdit.genero.*' => 'Seleccione una opción.',
            'usuEdit.name.*' => 'Ingrese un Usuario.',
            'usuEdit.email.*' => 'Ingrese un correo electrónico válido.',
            'usuEdit.password.*' => 'La contraseña no es valida.',
            'usuEdit.cargo.*' => 'Ingrese un Cargo.',
            'usuEdit.roles_id.*' => 'Seleccione una opción.',
            'usuEdit.institucions_id.*' => 'Seleccione una opción.',
        ]);
        // Convertir valores a mayúsculas antes de actualizar
        $this->usuEdit['nombre'] = mb_strtoupper($this->usuEdit['nombre'], 'UTF-8');
        $this->usuEdit['ap_paterno'] = mb_strtoupper($this->usuEdit['ap_paterno'], 'UTF-8');
        $this->usuEdit['ap_materno'] = mb_strtoupper($this->usuEdit['ap_materno'], 'UTF-8');
        $this->usuEdit['profesion'] = mb_strtoupper($this->usuEdit['profesion'], 'UTF-8');
        $this->usuEdit['complemento'] = mb_strtoupper($this->usuEdit['complemento'], 'UTF-8');
        $this->usuEdit['cargo'] = mb_strtoupper($this->usuEdit['cargo'], 'UTF-8');
        
        

        // Buscar el usuario por su ID
        $usuario = Usuario::find($this->usuEditId);

        // Verificar si el usuario existe
        if ($usuario) {
            // Mapear el género de cadena a entero
            $generoInt = ($this->usuEdit['genero'] === 'MASCULINO') ? 1 : 0;


            // Actualizar los datos del usuario
            $usuario->update([
                'nombre' => $this->usuEdit['nombre'],
                'ap_paterno' => $this->usuEdit['ap_paterno'],
                'ap_materno' => $this->usuEdit['ap_materno'],
                'ci' => $this->usuEdit['ci'],
                'complemento' => $this->usuEdit['complemento'],
                'emitido' => $this->usuEdit['emitido'],
                'nacimiento' => $this->usuEdit['nacimiento'],
                'celular' => $this->usuEdit['celular'],
                'genero' => $generoInt,
                'profesion' => $this->usuEdit['profesion'],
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
            // Actualizar la lista de usuarios después de guardar
            // Volver a realizar la consulta para obtener los usuarios actualizados
            $this->user = Usuario::whereHas('usuarios_Roles', function ($query) {
                $query->where('roles_id', 1);
            })->get();
        }
    }

    public function destroy($instId)
    {
        $inst = Usuario::where('id', $instId)->update(['estado' => '0']);
        // Volver a realizar la consulta para obtener los usuarios actualizados
        $this->user = Usuario::whereHas('usuarios_Roles', function ($query) {
            $query->where('roles_id', 1);
        })->get();
    }

    public function reingresar($instId)
    {

        $inst = Usuario::where('id', $instId)->update(['estado' => '1']);
        // Volver a realizar la consulta para obtener los usuarios actualizados
        $this->user = Usuario::whereHas('usuarios_Roles', function ($query) {
            $query->where('roles_id', 1);
        })->get();
    }

    public function mount()
    {
        // $this->user = User::all();

        $this->user = Usuario::whereHas('usuarios_Roles', function ($query) {
            $query->where('roles_id', 1);
        })->get();

        $this->rols = Roles::all();
        $this->inst = Institucions::all();
    }

    public function render()
    {
        $usuarios =  Usuario::whereHas('usuarios_Roles', function ($query) {
            $query->where('roles_id', 1);
        })
            ->where('ci', 'like', '%' . $this->search . '%')
            ->orderBy($this->sort, $this->direction)
            ->paginate(10);

            // $rol = Auth::user()->rol->nombre;
        return view('livewire.usuarios.usuarios', compact('usuarios', ));
    }
}
