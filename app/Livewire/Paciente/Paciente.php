<?php

namespace App\Livewire\Paciente;

use App\Models\Consulta;
use App\Models\Deceso;
use App\Models\Enfermedad;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
// Carbon para la validacion
use Carbon\Carbon;
use Livewire\WithPagination;

class Paciente extends Component
{
    use WithPagination;
    // Resetear la paginación cuando se actualiza la búsqueda
    public function updatingSearch()
    {
        $this->resetPage();
    }
    public $search = '';
    public $buscar;

    // para la tabla order y buqueda
    public $sort = 'id';
    public $direction = 'desc';

    public $openEditarPaciente = false;
    public $openCrear = false;
    public $openDeceso = false;
    public $openConsulta = false;

    // para el modal de creación
    public $nombre, $ap_paterno, $ap_materno,
        $ci, $complemento, $nacimiento, $celular,
        $genero, $profesion, $estado;
    // para deceso
    public $deceso, $prestador, $motivo, $fecha_deceso, $usuario_id = '';
    public $paciente10;
    //propiedad para M:N
    public $consultas;
    public $selectEnfermedades = [];
    public $consulta;
    public $enfermedades;
    // propiedades para consulta
    public $repetida, $descripcion, $tipo_consulta, $sintomas, $diagnostico, $tratamiento, $receta;
    // para recuperar  los datos en la tabla
    public $pacienteEdit = [
        'category_id' => '',
        'nombre' => '',
        'ap_paterno' => '',
        'ap_materno' => '',
        'ci',
        'complemento' => '',
        'nacimiento' => '',
        'celular' => '',
        'profesion' => '',
        'genero' => '',
        'estado' => '',
        'openCrear' => '',
    ];
    // para update
    public $pacienteEditId = '';
    public $paciente, $usuario;

    // para resetear la tabla al momento de crear
    public function resetForm()
    {
        $this->resetValidation();
        $this->reset([
            'nombre',
            'ap_paterno',
            'ap_materno',
            'ci',
            'complemento',
            'nacimiento',
            'celular',
            'profesion',
            'genero',
            'estado',
            'openCrear',
        ]);
    }

    // para resetear el modal de edicion
    public function resetFormEditPaciente()
    {
        $this->resetValidation();
        $this->reset(['openEditarPaciente']);
    }

    public function resetFormDeceso()
    {
        $this->resetValidation();
        $this->reset(['prestador', 'motivo', 'fecha_deceso', 'usuario_id', 'openDeceso', 'selectEnfermedades']);
    }

    public function resetFormConsulta()
    {
        $this->resetValidation();
        $this->reset([
            'openConsulta',
            'descripcion',
            'tipo_consulta',
            'sintomas',
            'diagnostico',
            'tratamiento',
            'receta',
            'usuario_id',
            'selectEnfermedades'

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

    // Método mount para cargar los datos de usuario al iniciar el componente
    public function mount()
    {
        $this->enfermedades = Enfermedad::all();
        $this->consultas = Consulta::all();
        $this->refreshUsers();
    }

    // Método para actualizar los datos de usuario
    public function refreshUsers()
    {   
        // rebiar
        $this->paciente10 = Usuario::whereDoesntHave('usuarios_Roles')->get();
    }

    // Método updated para actualizar los datos de usuario cuando se actualiza el estado del componente
    public function updated()
    {
        $this->refreshUsers();
    }
    // =======

    public function saveDeceso()
    {
        $this->validate([
            // 'prestador' => ['required', 'string', 'alpha'],
            'motivo' => ['required', 'string', 'max:250'],
            'usuario_id' => ['required', 'numeric'], // Agregamos la regla 'numeric' para asegurar que sea un número
        ], [
            // 'prestador.required' => 'El prestador es obligatorio.',
            // 'prestador.alpha' => 'El prestador solo puede contener letras.',
            'motivo.required' => 'El motivo es obligatorio.',
            'motivo.max' => 'El motivo no puede exceder los 250 caracteres.',
            'usuario_id.required' => 'El usuario ID es obligatorio.',
            'usuario_id.numeric' => 'El usuario ID debe ser un número.',
        ]);

        $deceso = Deceso::create([
            // 'prestador' => $this->prestador,
            'motivo' => $this->motivo,
            'fecha_deceso' => now()->toDateString(), // Establecemos la fecha deceso como la fecha actual
            'registro' => Auth::user()->usuario,
            'usuario_id' => $this->usuario_id,
        ]);

        $this->reset(['motivo', 'usuario_id', 'openDeceso']);
        $this->deceso = Deceso::all();
    }
    public function save()
    {
        // Validación
        $this->validate([
            'nombre' => ['required', 'min:3', 'max:100', 'regex:/^[A-ZÁÉÍÓÚÑ][a-zA-Záéíóúñ\s]+(?:\s[A-ZÁÉÍÓÚÑ][a-zA-Záéíóúñ\s]+)?$/'],
            'ap_paterno' => ['required', 'min:3', 'max:100', 'regex:/^[A-ZÁÉÍÓÚÑ][a-zA-Záéíóúñ\s]+$/'],
            'ap_materno' => ['required', 'min:3', 'max:100', 'regex:/^[A-ZÁÉÍÓÚÑ][a-zA-Záéíóúñ\s]+$/'],
            'ci' => 'required|numeric|digits:7',
            'complemento' => 'required',
            'nacimiento' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $edad = Carbon::now()->diff(Carbon::createFromFormat('Y-m-d', $value))->y;
                    if ($edad < 1 || $edad > 70) {
                        $fail('La fecha de nacimiento no es válida.');
                    }
                }
            ],
            'celular' => 'required|numeric|digits:8',
            'profesion' => ['required', 'min:5', 'max:100'],
            'genero' => 'required',
            // 'estado' => 'required',
        ], [
            'nombre.*' => 'Ingrese un nombre válido (mínimo 3 letras), comenzando con mayúscula.',
            'ap_paterno.*' => 'Ingrese un apellido paterno válido (mínimo 3 letras), comenzando con mayúscula.',
            'ap_materno.*' => 'Ingrese un apellido materno válido (mínimo 3 letras), comenzando con mayúscula.',
            'ci.*' => 'Ingrese un CI válido (7 dígitos numéricos).',
            'complemento.*' => 'Seleccione una opción válida.',
            'nacimiento.*' => 'Ingrese una fecha de nacimiento válida (entre 1 y 70 años).',
            'celular.*' => 'Número no válido (8 dígitos numéricos).',
            'profesion.*' => 'Ingrese una profesión válida (mínimo 5 letra).',
            'genero.*' => 'El género es obligatorio',
            // 'estado.*' => 'El estado es obligatorio',
        ]);


        //End validadcion

        $estadoInt = ($this->estado === 'Activo') ? 0 : 1; //El estado crea activo por defecto 
        $generoInt = ($this->genero === 'Masculino') ? 0 : 1;
        $paciente = Usuario::create(
            $this->only(
                'nombre',
                'ap_paterno',
                'ap_materno',
                'ci',
                'complemento',
                'nacimiento',
                'celular',
                'profesion',
            ) + [
                'genero' => $generoInt,
                'estado' => 0,
                'registro' => Auth::user()->usuario,
            ]
        );

        $this->reset([
            'nombre',
            'ap_paterno',
            'ap_materno',
            'ci',
            'complemento',
            'nacimiento',
            'celular',
            'genero',
            'profesion',
            // 'estado',
            'openCrear'
        ]);

        $this->paciente = Usuario::all();
    }

    public function edit($pacienteId)
    {

        $this->openEditarPaciente = true;

        // para conocer el postId y aceder en el metodo update
        $this->pacienteEditId = $pacienteId;
        //remplaza los valore 
        $paciente = Usuario::find($pacienteId);
        $this->pacienteEdit['nombre'] = $paciente->nombre;
        $this->pacienteEdit['ap_paterno'] = $paciente->ap_paterno;
        $this->pacienteEdit['ap_materno'] = $paciente->ap_materno;
        $this->pacienteEdit['ci'] = $paciente->ci;
        $this->pacienteEdit['complemento'] = $paciente->complemento;
        $this->pacienteEdit['nacimiento'] = $paciente->nacimiento;
        $this->pacienteEdit['celular'] = $paciente->celular;
        $this->pacienteEdit['genero'] = ($paciente->genero == 0) ? 'Masculino' : 'Femenino';
        $this->pacienteEdit['profesion'] = $paciente->profesion;
    }

    public function update()
    {
        $paciente = Usuario::find($this->pacienteEditId);

        // validacion
        $this->validate([
            'pacienteEdit.nombre' => ['required', 'min:3', 'max:100', 'regex:/^[A-ZÁÉÍÓÚÑ][a-zA-Záéíóúñ\s]+(?:\s[A-ZÁÉÍÓÚÑ][a-zA-Záéíóúñ\s]+)?$/'],
            'pacienteEdit.ap_paterno' => ['required', 'min:3', 'max:100', 'regex:/^[A-ZÁÉÍÓÚÑ][a-zA-Záéíóúñ\s]+$/'],
            'pacienteEdit.ap_materno' => ['required', 'min:3', 'max:100', 'regex:/^[A-ZÁÉÍÓÚÑ][a-zA-Záéíóúñ\s]+$/'],
            'pacienteEdit.ci' => 'required|numeric|digits:7',
            'pacienteEdit.complemento' => 'required',
            'pacienteEdit.nacimiento' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $edad = Carbon::now()->diff(Carbon::createFromFormat('Y-m-d', $value))->y;
                    if ($edad < 1 || $edad > 70) {
                        $fail('La fecha de nacimiento no es válida.');
                    }
                }
            ],
            'pacienteEdit.celular' => 'required|numeric|digits:8',
            'pacienteEdit.profesion' => ['required', 'min:5', 'max:100'],
            'pacienteEdit.genero' => 'required',
            // 'estado' => 'required',
        ], [
            'pacienteEdit.nombre.*' => 'Ingrese un nombre válido (mínimo 3 letras), comenzando con mayúscula.',
            'pacienteEdit.ap_paterno.*' => 'Ingrese un apellido paterno válido (mínimo 3 letras), comenzando con mayúscula.',
            'pacienteEdit.ap_materno.*' => 'Ingrese un apellido materno válido (mínimo 3 letras), comenzando con mayúscula.',
            'pacienteEdit.ci.*' => 'Ingrese un CI válido (7 dígitos numéricos).',
            'pacienteEdit.complemento.*' => 'Seleccione una opción válida.',
            'pacienteEdit.nacimiento.*' => 'Ingrese una fecha de nacimiento válida (entre 1 y 70 años).',
            'pacienteEdit.celular.*' => 'Número no válido (8 dígitos numéricos).',
            'pacienteEdit.profesion.*' => 'Ingrese una profesión válida (mínimo 5 letra).',
            'pacienteEdit.genero.*' => 'El género es obligatorio',
            // 'estado.*' => 'El estado es obligatorio',
        ]);
        //End validacion

        $paciente->update([
            'nombre' => $this->pacienteEdit['nombre'],
            'ap_paterno' => $this->pacienteEdit['ap_paterno'],
            'ap_materno' => $this->pacienteEdit['ap_materno'],
            'ci' => $this->pacienteEdit['ci'],
            'complemento' => $this->pacienteEdit['complemento'],
            'nacimiento' => $this->pacienteEdit['nacimiento'],
            'celular' => $this->pacienteEdit['celular'],
            'genero' => ($this->pacienteEdit['genero'] == 'Masculino') ? 0 : 1,
        ]);
        $this->reset(['pacienteEditId', 'pacienteEdit', 'openEditarPaciente']);

        //pedir que refresque 
        $this->paciente = Usuario::all();
    }

    public function saveConsulta()
    {
        $this->validate([
            'descripcion' => 'required|string|min:15|max:250',
            'tipo_consulta' => 'required',
            'sintomas' => 'required|string|min:15|max:250',
            'diagnostico' => 'required|string|min:15|max:250',
            'tratamiento' => 'required|string|min:15|max:250',
            'receta' => 'required|string|min:15|max:250',
            'usuario_id' => 'required',
        ], [
            'descripcion.required' => 'El campo descripción es obligatorio.',
            'descripcion.string' => 'El campo descripción debe contener como minimo NO HAY DESCRIPCION.',
            'descripcion.min' => 'El campo descripción debe tener al menos :min letras.',
            'descripcion.max' => 'El campo descripción no debe tener más de :max letras.',
            'tipo_consulta.required' => 'El campo es obligatorio.',

            'sintomas.required' => 'El campo síntomas es obligatorio.',
            'sintomas.string' => 'El campo síntomas debe contener como minimo NO HAY DESCRIPCION.',
            'sintomas.min' => 'El campo síntomas debe tener al menos :min letras.',
            'sintomas.max' => 'El campo síntomas no debe tener más de :max letras.',
            'diagnostico.required' => 'El campo diagnóstico es obligatorio.',
            'diagnostico.string' => 'El campo diagnóstico debe contener como minimo NO HAY DESCRIPCION.',
            'diagnostico.min' => 'El campo diagnóstico debe tener al menos :min letras.',
            'diagnostico.max' => 'El campo diagnóstico no debe tener más de :max letras.',
            'tratamiento.required' => 'El campo tratamiento es obligatorio.',
            'tratamiento.string' => 'El campo tratamiento debe contener como minimo NO HAY DESCRIPCION.',
            'tratamiento.min' => 'El campo tratamiento debe tener al menos :min letras.',
            'tratamiento.max' => 'El campo tratamiento no debe tener más de :max letras.',
            'receta.required' => 'El campo receta es obligatorio.',
            'receta.string' => 'El campo receta debe contener como minimo NO HAY DESCRIPCION.',
            'receta.min' => 'El campo receta debe tener al menos :min letras.',
            'receta.max' => 'El campo receta no debe tener más de :max letras.',
            'usuario_id.required' => 'El campo es obligatorio.',
        ]);


        // Convertir 'Activo' a un Inactivo
        $estadoInt = ($this->estado === 'Activo') ? 0 : 1;

        $consultas = Consulta::create([
            'consulta' => now()->toDateString(), // Establecemos la fecha deceso como la fecha actual
            // 'repetida' => $repetidaInt,
            'descripcion' => $this->descripcion,
            'tipo_consulta' => $this->tipo_consulta,
            'sintomas' => $this->sintomas,
            'diagnostico' => $this->diagnostico,
            'tratamiento' => $this->tratamiento,
            'receta' => $this->receta,
            'usuario_id' => $this->usuario_id,
            'estado' => 0,
            'registrado' => Auth::user()->usuario

        ]);

        $consultas->enfermedades()->attach($this->selectEnfermedades);
        $this->reset(['selectEnfermedades', 'consulta', 'descripcion', 'tipo_consulta', 'sintomas', 'diagnostico', 'tratamiento', 'receta', 'usuario_id', 'openConsulta',]);
        $this->consulta = Consulta::all();
    }

    // ???????????   
    // Inicializar selectEnfermedades como un array vacío
    // public $selectEnfermedade = [];
    // public $select;

    // public function guardarEnfermedad()
    // {
    //     array_push($this->selectEnfermedades, $this->select);

    //     $this->reset('select');
    // }

    // public function eliminar($index)
    // {
    //     unset($this->selectEnfermedades[$index]);
    // }

    // ???????????

    public function render()
    {
        
        $pacientes = Usuario::where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('ap_paterno', 'like', '%' . $this->search . '%')
            ->orWhere('ap_materno', 'like', '%' . $this->search . '%')
            ->orWhere('ci', 'like', '%' . $this->search . '%')
            ->orderBy($this->sort, $this->direction)
            ->paginate(5);
        return view('livewire.paciente.paciente', compact('pacientes'));
    }

}
