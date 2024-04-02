<?php

namespace App\Livewire\Institucion;

use App\Models\Institucions;
use App\Models\Tipos_institucions;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Institucion extends Component
{
    use WithPagination;

    public $openCrear = false, $openEditar = false;

    // propiedades para buscar
    public $search;
    public $sort = 'id';
    public $direction = 'desc';
    public $instEditId = [
        'nombre' => '',
        'direccion' => '',
        'telefono' => '',
        'estado' => '',
    ];
    public $instEdit = [
        'nombre' => '',
        'direccion' => '',
        'telefono' => '',
        'estado' => '',
    ];


    public $nombre, $direccion, $telefono, $estado,
        $institucion, $tipo, $tipos_institucions_id = '',
        $tipo_institucions_id;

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
        $this->resetValidation();
        $this->reset(['nombre', 'direccion', 'telefono', 'estado', 'openCrear', 'tipos_institucions_id']);
    }
    public function resetMoldal()
    {
        $this->resetValidation();
        $this->reset(['openEditar']);
    }

    public function mount()
    {
        $this->institucion = Institucions::all();
        $this->tipo = Tipos_institucions::all();
    }

    public function save()
    {

        $this->validate([
            'nombre' => 'required|max:100',
            'direccion' => 'required|string|max:250',
            'telefono' => 'required|numeric|digits:8',
            'estado' => 'required|in:Activo,Inactivo',
            'tipos_institucions_id' => 'required|exists:tipos_institucions,id',
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no debe ser mayor de 100 caracteres.',
            'direccion.required' => 'La dirección es obligatoria.',
            'direccion.max' => 'La dirección no debe ser mayor de 250 caracteres.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.max' => 'El teléfono no debe ser mayor de 8 caracteres.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser "Activo" o "Inactivo".',
            'tipos_institucions_id.required' => 'El tipo de institución es obligatorio.',
            'tipos_institucions_id.exists' => 'El tipo de institución seleccionado no es válido.',
        ]);


        $estadoInt = ($this->estado === 'Activo') ? 1 : 2;

        Institucions::create(
            $this->only(['nombre', 'direccion', 'telefono']) + [
                'estado' => $estadoInt,
                'registro' => Auth::user()->usuario,
                'tipos_institucions_id' => $this->tipos_institucions_id,
            ]
        );

        $this->reset(['nombre', 'direccion', 'telefono', 'estado', 'openCrear', 'tipos_institucions_id']);
        $this->institucion = Institucions::all();
    }

    public function edit($instId)
    {
        $this->openEditar = true;

        // Guardar el ID de la institución para editar
        $this->instEditId = $instId;

        // Obtener la institución para editar
        $institucion = Institucions::findOrFail($instId);

        // Asignar los valores a instEdit sin operadores if ni null
        $this->instEdit['nombre'] = $institucion->nombre;
        $this->instEdit['direccion'] = $institucion->direccion;
        $this->instEdit['telefono'] = $institucion->telefono;
        $this->instEdit['estado'] = ($institucion->estado == 1) ? 'Activo' : 'Inactivo';

        // Obtener el tipo de institución asociado a la institución
        $tipo_institucion = Tipos_institucions::findOrFail($institucion->tipos_institucions_id);

        // Asignar el valor de tipos_institucions_id a instEdit 
        $this->instEdit['tipos_institucions_id'] = $tipo_institucion->id;
    }


    public function update()
    {
        $this->validate([
            'instEdit.nombre' => 'required|string|max:100',
            'instEdit.direccion' => 'required|string|max:250',
            'instEdit.telefono' => 'required|numeric|max:99999999', // Acepta solo números y máximo 8 dígitos
            'instEdit.estado' => 'required|in:Activo,Inactivo',
            'instEdit.tipos_institucions_id' => 'required|exists:tipos_institucions,id',
        ], [
            'instEdit.nombre.required' => 'El nombre es obligatorio.',
            'instEdit.nombre.max' => 'El nombre no debe tener más de 100 caracteres.',
            'instEdit.direccion.required' => 'La dirección es obligatoria.',
            'instEdit.direccion.max' => 'La dirección no debe tener más de 250 caracteres.',
            'instEdit.telefono.required' => 'El teléfono es obligatorio.',
            'instEdit.telefono.numeric' => 'El teléfono debe ser un valor numérico.',
            'instEdit.telefono.max' => 'El teléfono debe tener como máximo 8 dígitos.',
            'instEdit.estado.required' => 'El estado es obligatorio.',
            'instEdit.estado.in' => 'El estado debe ser "Activo" o "Inactivo".',
            'instEdit.tipos_institucions_id.required' => 'El tipo de institución es obligatorio.',
            'instEdit.tipos_institucions_id.exists' => 'El tipo de institución seleccionado no es válido.',
        ]);


        // Buscar la institución por su ID
        $institucion = Institucions::find($this->instEditId);

        // Mapear el estado de cadena a entero
        $estadoInt = ($this->instEdit['estado'] === 'Activo') ? 1 : 2;

        // Actualizar los datos de la institución
        $institucion->update([
            'nombre' => $this->instEdit['nombre'],
            'direccion' => $this->instEdit['direccion'],
            'telefono' => $this->instEdit['telefono'],
            'estado' => $estadoInt,
            'tipos_institucions_id' => $this->instEdit['tipos_institucions_id'],
            // Otros campos que desees actualizar
        ]);

        // Resetear los valores del formulario y la variable de control
        $this->reset(['instEditId', 'instEdit', 'openEditar']);
    }

    public function destroy($instId)
    {
        $inst = Institucions::find($instId);
        $inst->delete();
        $this->institucion = Institucions::all();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $inst = Institucions::where('nombre', 'like', '%' . $this->search . '%')
            ->orderBy($this->sort, $this->direction)
            ->paginate(6);
        return view('livewire.institucion.institucion', compact('inst'));
    }
}
