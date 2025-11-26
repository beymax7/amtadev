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
        'red' => '',
        'estado' => '',
    ];
    public $instEdit = [
        'nombre' => '',
        'direccion' => '',
        'telefono' => '',
        'red' => '',
        'estado' => '',
    ];


    public $nombre, $direccion, $telefono, $estado, $red,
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
        // validacion  
        $this->validate([
            'nombre' => ['required', 'min:3', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'direccion' => ['required', 'min:5', 'max:100', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'telefono' => ['required', 'numeric', 'digits_between:7,10'],
            'tipos_institucions_id' => ['required', 'exists:tipos_institucions,id'],
        ], [
            'nombre.*' => 'Ingrese un nombre válido.',
            'direccion.*' => 'Ingrese una dirección válida.',
            'telefono.*' => 'Ingrese un número de teléfono. ',
            'tipos_institucions_id.*' => 'Seleccione .',
        ]);

        $estadoInt = ($this->estado === 'Activo') ? 1 : 0;

        Institucions::create([
                'nombre'=> mb_strtoupper($this->nombre, 'UTF-8'), 
                'direccion'=> mb_strtoupper($this->direccion, 'UTF-8'), 
                'telefono'=>$this->telefono, 
                'red'=>$this->red,] 
                + [
                'estado' => 1,
                'registro' => Auth::user()->id,
                'tipos_institucions_id' => $this->tipos_institucions_id,
            ]
        );

        $this->reset(['nombre', 'direccion', 'telefono', 'red', 'openCrear', 'tipos_institucions_id']);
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
        $this->instEdit['red'] = $institucion->red;

        // Obtener el tipo de institución asociado a la institución
        $tipo_institucion = Tipos_institucions::findOrFail($institucion->tipos_institucions_id);

        // Asignar el valor de tipos_institucions_id a instEdit 
        $this->instEdit['tipos_institucions_id'] = $tipo_institucion->id;
    }


    public function update()
    {

        // Validar los campos antes de actualizar
        $this->validate([
            'instEdit.nombre' => ['required', 'min:3', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'instEdit.direccion' => ['required', 'min:5', 'max:100', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'instEdit.telefono' => ['required', 'numeric', 'digits_between:7,10'],
            'instEdit.tipos_institucions_id' => ['required'],
        ], [
            'instEdit.nombre.*' => 'Ingrese un nombre válido.',
            'instEdit.direccion.*' => 'Ingrese una dirección válida.',
            'instEdit.telefono.*' => 'Ingrese un número de teléfono válido.',
            'instEdit.tipos_institucions_id.*' => 'Seleccione un tipo de institución válido.',
        ]);
        // Convertir valores a mayúsculas antes de actualizar
        $this->instEdit['nombre'] = mb_strtoupper($this->instEdit['nombre'], 'UTF-8');
        $this->instEdit['direccion'] = mb_strtoupper($this->instEdit['direccion'], 'UTF-8');
        

        // Buscar la institución por su ID
        $institucion = Institucions::find($this->instEditId);

        // Mapear el estado de cadena a entero
        $estadoInt = ($this->instEdit['estado'] === 'Activo') ? 1 : 2;

        // Actualizar los datos de la institución
        $institucion->update([
            'nombre' => $this->instEdit['nombre'],
            'direccion' => $this->instEdit['direccion'],
            'telefono' => $this->instEdit['telefono'],
            'red' => $this->instEdit['red'],
            'tipos_institucions_id' => $this->instEdit['tipos_institucions_id'],
            // Otros campos que desees actualizar
        ]);

        // Resetear los valores del formulario y la variable de control
        $this->reset(['instEditId', 'instEdit', 'openEditar']);
    }

    public function destroy($instId)
    {   
        $inst = Institucions::where('id', $instId)->update(['estado' => '0']);
        $this->institucion = Institucions::all();
    }

    public function reingresar($instId)
    {

        $inst = Institucions::where('id', $instId)->update(['estado' => '1']);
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
