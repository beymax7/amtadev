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
        $this->reset(['nombre', 'direccion', 'telefono', 'estado', 'openCrear', 'tipos_institucions_id']);
    }

    public function mount()
    {
        $this->institucion = Institucions::all();
        $this->tipo = Tipos_institucions::all();
    }

    public function save()
    {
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
        // Buscar la institución por su ID
        $institucion = Institucions::find($this->instEditId);

        // Verificar si la institución existe
        if ($institucion) {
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
