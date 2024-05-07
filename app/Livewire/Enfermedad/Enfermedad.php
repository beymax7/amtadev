<?php

namespace App\Livewire\Enfermedad;

use App\Models\Enfermedad as ModelsEnfermedad;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Enfermedad extends Component
{
    // para abrir el modal de creacion
    public $openCrear = false;
    public $openEditar = false;
    // para la tabla order y buqueda
    public $search;
    public $sort = 'id';
    public $direction = 'desc';

    public $nombre, $descripcion, $open, $enfermedad, $estado;
    public $enfEditId = '';

    public function resetForm()
    {
        $this->resetValidation();
        $this->reset(['nombre', 'descripcion', 'openCrear']);
    }

    public $enfEdit = [
        'nombre' => '',
        'descripcion' => '',
    ];

    public function resetFormEdit()
    {
        $this->resetValidation();
        $this->reset(['openEditar']);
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
        $estadoInt = ($this->estado === 'Activo') ? 1 : 0;
        // Validar los campos antes de crear una nueva enfermedad
        $this->validate([
            'nombre' => ['required', 'min:3', 'max:50'],
            'descripcion' => ['required', 'min:5', 'max:100'],
        ], [
            'nombre.*' => 'Ingrese un nombre válido.',
            'descripcion.*' => 'Ingrese una descripción válida.',
        ]);

        ModelsEnfermedad::create([
                'nombre'=> strtoupper($this->nombre),
                'descripcion'=> strtoupper($this->descripcion),]
            + [
                'estado' => 1,
                'registro' => Auth::user()->usuario,
            ]
        );

        $this->reset([
            'nombre',
            'descripcion',
            'openCrear'
        ]);

        $this->enfermedad = ModelsEnfermedad::all();
    }

    public function edit($enfId)
    {

        $this->openEditar = true;

        // para conocer el postId y aceder en el metodo update
        $this->enfEditId = $enfId;
        //remplaza los valore 
        $enfer = ModelsEnfermedad::find($enfId);
        $this->enfEdit['nombre'] = $enfer->nombre;
        $this->enfEdit['descripcion'] = $enfer->descripcion;
    }

    public function update()
    {

        // Validar los campos antes de actualizar la enfermedad
        $this->validate([
            'enfEdit.nombre' => ['required', 'min:3', 'max:50'],
            'enfEdit.descripcion' => ['required', 'min:5', 'max:100'],
        ], [
            'enfEdit.nombre.*' => 'Ingrese un nombre válido.',
            'enfEdit.descripcion.*' => 'Ingrese una descripción válida.',
        ]);
        // Convertir valores a mayúsculas 
        $this->enfEdit['nombre'] = strtoupper($this->enfEdit['nombre']);
        $this->enfEdit['descripcion'] = strtoupper($this->enfEdit['descripcion']);

        $Enfermeda = ModelsEnfermedad::find($this->enfEditId);

        $Enfermeda->update([
            'nombre' => $this->enfEdit['nombre'], // Acceder a 'nombre' desde $this->enfEdit
            'descripcion' => $this->enfEdit['descripcion'], // Acceder a 'descripcion' desde $this->enfEdit
        ]);

        $this->reset(['enfEditId', 'enfEdit', 'openEditar']);

        $this->enfermedad = ModelsEnfermedad::all();
    }

    public function destroy($instId)
    {
        $inst = ModelsEnfermedad::where('id', $instId)->update(['estado' => '0']);
        $this->enfermedad = ModelsEnfermedad::all();
    }

    public function reingresar($instId)
    {

        $inst = ModelsEnfermedad::where('id', $instId)->update(['estado' => '1']);
        $this->enfermedad = ModelsEnfermedad::all();
    }

    public function render()
    {
        $enfermedades = ModelsEnfermedad::where('nombre', 'like', '%' . $this->search . '%')
            ->orderBy($this->sort, $this->direction)
            ->paginate(5);
        return view('livewire.enfermedad.enfermedad', compact('enfermedades'));
    }
}
