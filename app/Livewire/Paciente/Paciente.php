<?php

namespace App\Livewire\Paciente;

use App\Models\Consulta;
use App\Models\Deceso;
use App\Models\Enfermedad;
use App\Models\Prenatal;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
// Carbon para la validacion
use Carbon\Carbon;
use Livewire\WithPagination;
use WireUi\Traits\Actions;

use Barryvdh\DomPDF\Facade\Pdf;

class Paciente extends Component
{
    use Actions;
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
    public $openPrenatal = false;
    public $openConsulta = false;

    // modal para ver pdf descarga
    public $open=false;

    // para el modal de creación
    public $nombre, $ap_paterno, $ap_materno,
        $ci, $complemento, $nacimiento, $celular, $emitido, $procedencia,
        $genero, $profesion, $estado;

    //para recuperar el Id de PDF
    public $pacienteId;

    public $paciente10;
    //propiedad para M:N
    public $consultas;
    public $selectEnfermedades = [];
    public $consulta;
    public $enfermedades;
    // propiedades para consulta
    public $tratamiento, $ref_cont, $observaciones, $observacion, $fecha_consulta, $pacienteid;
    // propiedades para prenatal
    public   $control_prenatal, $parto_establecimiento,
        $parto_domicilio, $control_nacido, $control_madre, $deceso_nacido,
        $deceso_madre, $prevencion, $usuario_id;
    // para recuperar  los datos en la tabla

    public $pacienteEdit = [
        'category_id' => '',
        'nombre' => '',
        'ap_paterno' => '',
        'ap_materno' => '',
        'ci' => '',
        'complemento' => '',
        'emitido' => '',
        'nacimiento' => '',
        'celular' => '',
        'procedencia' => '',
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
            'emitido',
            'nacimiento',
            'celular',
            'procedencia',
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

    public function resetFormConsulta()
    {
        $this->resetValidation();
        $this->reset([
            'openConsulta',
            'tratamiento',
            'ref_cont',
            'fecha_consulta',
            'observacion',
            'usuario_id',
            'selectEnfermedades'

        ]);
    }

    public function resetFormPrenatal()
    {
        $this->resetValidation();
        $this->reset([
            'openPrenatal',
            'control_prenatal',
            'parto_establecimiento',
            'parto_domicilio',
            'control_nacido',
            'control_madre',
            'deceso_nacido',
            'deceso_madre',
            'prevencion',
            'fecha_consulta',
            'observaciones',
            'usuario_id',
            'openPrenatal'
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
        $this->paciente10 = Usuario::whereDoesntHave('usuarios_Roles')->get();
    }

    public function save()
    {
        // validaicon
        $this->validate([
            'nombre' => ['required', 'min:3', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'ap_paterno' => ['required', 'min:3', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'ap_materno' => ['required', 'min:3', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'ci' => 'required|numeric|digits_between:6,7',
            'emitido' => 'required',
            'complemento' => ['nullable', 'min:2', 'max:2', 'regex:/^[0-9][a-zA-ZÁÉÍÓÚÑáéíóúñ]$/'],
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
            'procedencia' => ['required', 'min:5', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'genero' => 'required',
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
            'procedencia.*' => 'No es válido.',
            'genero.*' => 'Seleccione una opción.',
        ]);
        //End validadcion

        $estadoInt = ($this->estado === 'Activo') ? 1 : 0; //El estado crea activo por defecto 
        $generoInt = ($this->genero === 'MASCULINO') ? 1 : 0;
        Usuario::create(
            [
                'nombre' => mb_strtoupper($this->nombre, 'UTF-8'),
                'ap_paterno' => mb_strtoupper($this->ap_paterno, 'UTF-8'),
                'ap_materno' => mb_strtoupper($this->ap_materno, 'UTF-8'),
                'ci' => $this->ci,
                'complemento' => mb_strtoupper($this->complemento, 'UTF-8'),
                'emitido' => $this->emitido,
                'nacimiento' => $this->nacimiento,
                'celular' => $this->celular,
                'procedencia' => mb_strtoupper($this->procedencia, 'UTF-8'),
                'profesion' => mb_strtoupper($this->profesion, 'UTF-8'),
                'genero' => $generoInt,
                'estado' => 1,
                'registro' => Auth::user()->id,
            ]
        );

        $this->reset([
            'nombre',
            'ap_paterno',
            'ap_materno',
            'ci',
            'complemento',
            'emitido',
            'nacimiento',
            'celular',
            'genero',
            'profesion',
            'procedencia',
            // 'estado',
            'openCrear'
        ]);

        $this->paciente10 = Usuario::whereDoesntHave('usuarios_Roles')->get();

        // DIALIGO
        $this->dialog([
            'title'       => '¡Registro exitoso!',
            'description' => 'El paciente ha sido registrado correctamente.',
            'icon'        => 'success'
        ]);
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
        $this->pacienteEdit['emitido'] = $paciente->emitido;
        $this->pacienteEdit['nacimiento'] = $paciente->nacimiento;
        $this->pacienteEdit['celular'] = $paciente->celular;
        $this->pacienteEdit['genero'] = ($paciente->genero == 1) ? 'MASCULINO' : 'FEMENINO';
        $this->pacienteEdit['profesion'] = $paciente->profesion;
        $this->pacienteEdit['procedencia'] = $paciente->procedencia;
    }

    public function update()
    {

        $this->validate([
            'pacienteEdit.nombre' => ['required', 'min:3', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'pacienteEdit.ap_paterno' => ['required', 'min:3', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'pacienteEdit.ap_materno' => ['required', 'min:3', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'pacienteEdit.ci' => 'required|numeric|digits_between:6,7',
            'pacienteEdit.emitido' => 'required',
            'pacienteEdit.complemento' => ['nullable', 'min:2', 'max:2', 'regex:/^[0-9][a-zA-ZÁÉÍÓÚÑáéíóúñ]$/'],
            'pacienteEdit.nacimiento' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $edad = Carbon::now()->diff(Carbon::createFromFormat('Y-m-d', $value))->y;
                    if ($edad < 1 || $edad > 70) {
                        $fail('Ingrese una fecha válida.');
                    }
                }
            ],
            'pacienteEdit.celular' => 'required|numeric|digits:8',
            'pacienteEdit.profesion' => ['required', 'min:5', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'pacienteEdit.procedencia' => ['required', 'min:5', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'pacienteEdit.genero' => 'required',
        ], [
            'pacienteEdit.nombre.*' => 'Ingrese un nombre válido.',
            'pacienteEdit.ap_paterno.*' => 'Ingrese un apellido válido.',
            'pacienteEdit.ap_materno.*' => 'Ingrese un apellido válido.',
            'pacienteEdit.ci.*' => 'Ingrese un CI válido.',
            'pacienteEdit.emitido.*' => 'Seleccione una opción.',
            'pacienteEdit.complemento.*' => 'Complemento no es válido.',
            'pacienteEdit.nacimiento.*' => 'La fecha no es válida.',
            'pacienteEdit.celular.*' => 'Número no válido.',
            'pacienteEdit.profesion.*' => 'Ingrese una profesión.',
            'pacienteEdit.procedencia.*' => 'No válido.',
            'pacienteEdit.genero.*' => 'Seleccione una opción.',
        ]);
        // Convertir valores a mayúsculas antes de actualizar
        $this->pacienteEdit['nombre'] = mb_strtoupper($this->pacienteEdit['nombre'], 'UTF-8');
        $this->pacienteEdit['ap_paterno'] = mb_strtoupper($this->pacienteEdit['ap_paterno'], 'UTF-8');
        $this->pacienteEdit['ap_materno'] = mb_strtoupper($this->pacienteEdit['ap_materno'], 'UTF-8');
        $this->pacienteEdit['procedencia'] = mb_strtoupper($this->pacienteEdit['procedencia'], 'UTF-8');
        $this->pacienteEdit['profesion'] = mb_strtoupper($this->pacienteEdit['profesion'], 'UTF-8');
        $this->pacienteEdit['complemento'] = mb_strtoupper($this->pacienteEdit['complemento'], 'UTF-8');


        $paciente = Usuario::find($this->pacienteEditId);

        $paciente->update([
            'nombre' => $this->pacienteEdit['nombre'],
            'ap_paterno' => $this->pacienteEdit['ap_paterno'],
            'ap_materno' => $this->pacienteEdit['ap_materno'],
            'ci' => $this->pacienteEdit['ci'],
            'emitido' => $this->pacienteEdit['emitido'],
            'complemento' => $this->pacienteEdit['complemento'],
            'nacimiento' => $this->pacienteEdit['nacimiento'],
            'celular' => $this->pacienteEdit['celular'],
            'genero' => ($this->pacienteEdit['genero'] == 'MASCULINO') ? 1 : 0,
            'procedencia' => $this->pacienteEdit['procedencia'],
            'profesion' => $this->pacienteEdit['profesion'],
        ]);
        $this->reset(['pacienteEditId', 'pacienteEdit', 'openEditarPaciente']);

        //pedir que refresque 
        $this->paciente10 = Usuario::whereDoesntHave('usuarios_Roles')->get();

        // dialog
        $this->dialog([
            'title'       => '¡Paciente actualizado!',
            'description' => 'Paciente se ha actualizado correctamente.',
            'icon'        => 'success'
        ]);
    }

    // pasa el parametro id del paciente para que selecione automaticamente
    public function OpenConsultaSet($pacienteId)
    {
        $this->pacienteid = $pacienteId;
        $this->openConsulta = true;
    }
    public function saveConsulta()
    {

        $this->validate([
            'tratamiento' => ['nullable', 'min:3', 'max:100', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'observacion' =>  ['nullable', 'min:3', 'max:100', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'selectEnfermedades' => ['nullable'],
        ], [
            'tratamiento.max' => 'El tratamiento no puede tener más de 100 caracteres.',
            'observacion.max' => 'Las observacion no pueden tener más de 100 caracteres.',
        ]);


        // Convertir 'Activo' a un Inactivo
        $estadoInt = ($this->estado === 'Activo') ? 1 : 0;
        // Asignar el valor correcto para ref_cont
        $ref_cont = ($this->ref_cont === null) ? null : (($this->ref_cont === 'Referencia') ? 1 : 0);

        $consultas = Consulta::create([
            'tratamiento' => mb_strtoupper($this->tratamiento, 'UTF-8'),
            'ref_cont' => $ref_cont, // Usar el valor asignado correctamente
            'observacion' => mb_strtoupper($this->observacion, 'UTF-8'),
            'fecha_consulta' => now()->toDateString(), // Formato de fecha correcto
            'estado' => 1,
            'registro' => Auth::user()->id,
            'usuario_id' => $this->pacienteid,
        ]);

        $consultas->enfermedades()->attach($this->selectEnfermedades);
        $this->reset(['selectEnfermedades', 'tratamiento', 'ref_cont', 'observacion', 'fecha_consulta', 'usuario_id', 'openConsulta']);
        $this->paciente10 = Usuario::whereDoesntHave('usuarios_Roles')->get();

        // dialog
        $this->dialog([
            'title'       => 'Registro Creado',
            'description' => 'El registro del servicio de medicina tradicional se ha creado con éxito.',
            'icon'        => 'success'
        ]);
    }
    public function OpenPrenatalSet($pacienteId)
    {
        $this->pacienteid = $pacienteId;
        $this->openPrenatal = true;
    }

    public function savePrenatal()
    {

        $this->validate(
            [
                'observaciones' =>  ['nullable', 'min:3', 'max:100', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            ],
            [
                'observaciones.max' => 'Las observaciones no puede tener más de 100 caracteres.',
            ]
        );

        $estadoInt = ($this->estado === 'Activo') ? 1 : 0; //El estado crea activo por defecto 
        $control_prenatal = ($this->control_prenatal === null) ? null : (($this->control_prenatal === 'Establecimiento') ? 1 : 0);
        $parto_establecimiento = ($this->parto_establecimiento === null) ? null : (($this->parto_establecimiento === 'nacido vivo') ? 1 : 0);
        $parto_domicilio = ($this->parto_domicilio === null) ? null : (($this->parto_domicilio === 'nacido vivo') ? 1 : 0);
        $contro_nacido = ($this->control_nacido) ? 1 : 0;
        $contro_madre = ($this->control_madre) ? 1 : 0;
        $deceso_nacido = ($this->deceso_nacido) ? 1 : 0;
        $deceso_madre = ($this->deceso_madre) ? 1 : 0;
        $ref_cont = ($this->ref_cont === null) ? null : (($this->ref_cont === 'Referencia') ? 1 : 0);
        $prevencion = ($this->prevencion === null) ? null : (($this->prevencion === 'Si') ? 1 : 0);


        Prenatal::create([
            'observaciones' => mb_strtoupper($this->observaciones, 'UTF-8'),
            'fecha_consulta' => now()->toDateString(), // Formato de fecha correcto 
            'control_prenatal' => $control_prenatal,
            'parto_establecimiento' => $parto_establecimiento,
            'parto_domicilio' => $parto_domicilio,
            'control_nacido' => $contro_nacido,
            'control_madre' => $contro_madre,
            'deceso_nacido' => $deceso_nacido,
            'deceso_madre' => $deceso_madre,
            'ref_cont' => $ref_cont,
            'prevencion' => $prevencion,
            'usuario_id' => $this->pacienteid,
            'estado' => 1,
            'registro' => Auth::user()->id,
        ]);
        $this->reset([
            'control_prenatal', 'parto_establecimiento', 'parto_domicilio', 'control_nacido', 'observaciones',
            'control_madre', 'deceso_nacido', 'deceso_madre', 'ref_cont', 'prevencion', 'openPrenatal'
        ]);

        $this->paciente10 = Usuario::whereDoesntHave('usuarios_Roles')->get();

        // dialog
        $this->dialog([
            'title'       => '¡Registro Exitoso!',
            'description' => 'El registro se ha creado satisfactoriamente para el control de embarazo, parto, puerperio y recién nacido.',
            'icon'        => 'success'
        ]);
    }

    public function destroy($instId)
    {
        $inst = Usuario::where('id', $instId)->update(['estado' => '0']);
        $this->paciente10 = Usuario::whereDoesntHave('usuarios_Roles')->get();

        // Dialogo de confirmación
        $this->dialog([
            'title'       => 'Paciente Dado de Baja',
            'description' => 'El paciente ha sido retirado exitosamente del sistema.',
            'icon'        => 'success'
        ]);
    }

    public function reingresar($instId)
    {

        $inst = Usuario::where('id', $instId)->update(['estado' => '1']);
        $this->paciente10 = Usuario::whereDoesntHave('usuarios_Roles')->get();

        // Dialogo de confirmación
        $this->dialog([
            'title'       => 'Paciente Reingresado',
            'description' => '¡Bienvenido de vuelta! El paciente ha sido reinstaurado en el sistema satisfactoriamente.',
            'icon'        => 'success'
        ]);
    }

    public function reportePdf($id)
    {
        date_default_timezone_set('America/La_Paz');
        $fecha_actual = date('Y-m-d');

        // Encuentra el paciente por su ID
        $paciente = Usuario::findOrFail($id);

        // Busca y recupera el último registro prenantal asociado al paciente
        $prenatales = $paciente->prenatals()->latest()->first();

        // Busca y recupera todos los registros de consultas asociados al paciente
        $consultas = $paciente->consultas()->latest()->first();

        // Recuperar las enfermedades asociadas a la última consulta
        $enfermedades_ultima_consulta = [];
        if ($consultas) {
            $enfermedades_ultima_consulta = $consultas->enfermedades;
        }

        // Carga la vista del PDF y pasa el paciente como dato
        $pdf = Pdf::loadView('pdf.paciente', compact('paciente', 'prenatales', 'consultas', 'enfermedades_ultima_consulta'));

        $pdf->setPaper('A4');
        // Descarga el PDF
        return $pdf->download('Registro_Atencion_' . $fecha_actual . '_.pdf');
    }

    public function placeholder()
    {
        return view('livewire.placeholders.carga');
    }

    // end valdacionen tiempo real
    public function render()
    {
        // Obtener pacientes que no tienen roles asignados y coinciden con la búsqueda por CI
        $pacientes = Usuario::whereDoesntHave('usuarios_Roles')
            ->where('ci', 'like', '%' . $this->search . '%')
            ->orderBy($this->sort, $this->direction)
            ->paginate(10);

        $rol = Auth::user()->rol->nombre;
        return view('livewire.paciente.paciente', compact('pacientes', 'rol'));
    }
}
