<?php

namespace App\Livewire\TipoInstitucion;

use App\Models\Tipos_institucions;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class TipoInstitucion extends Component
{

    // Resetear la paginación cuando se actualiza la búsqueda
    public function updatingSearch()
    {
        $this->resetPage();
    }

    use WithPagination;
    // propiedades para buscar
    public $search;
    public $sort = 'id';
    public $direction = 'desc';
    public $instituciones;

    // varialble para el modal crear
    public $nombre, $descripcion, $estado, $openCrear = false, $openEditar = false;

    public $instEdit = [
        'nombre' => '',
        'descripcion' => '',
        'estado' => '',
    ];

    public $instEditId = [
        'nombre' => '',
        'descripcion' => '',
        'estado' => '',
    ];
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
        $this->reset(['nombre', 'descripcion', 'estado', 'openCrear']);
    }

    public function resetMoldal()
    {
        $this->resetValidation();
        $this->reset(['openEditar']);
    }

    public function mount()
    {
        $this->instituciones = Tipos_institucions::all();
    }

    public function save()
    {   

        $this->validate([                                           
            'nombre' => ['required', 'min:3', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'descripcion' => ['required', 'min:3', 'max:100', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
        ], [
            'nombre.*' => 'Ingrese un nombre válido.',
            'descripcion.*' => 'Ingrese una descripción válida.',
        ]);

        $estadoInt = ($this->estado === 'Activo') ? 1 : 0;

        Tipos_institucions::create([
            'nombre' => mb_strtoupper ($this->nombre, 'UTF-8'),
            'descripcion' => mb_strtoupper ($this->descripcion, 'UTF-8'),
            'registro' => Auth::user()->id,
            'estado' => 1, // El valor mapeado

        ]);
        $this->reset(['nombre', 'descripcion','openCrear']);
        $this->instituciones = Tipos_institucions::all();
    }

    public function edit($instId)
    {
        $this->openEditar = true;

        // para update
        $this->instEditId = $instId;

        $insts = Tipos_institucions::find($instId);
        $this->instEdit['nombre'] = $insts->nombre;
        $this->instEdit['descripcion'] = $insts->descripcion;
    }

    public function update()
    {   
        // validacion
        $this->validate([
            'instEdit.nombre' => ['required', 'min:3', 'max:20', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
            'instEdit.descripcion' => ['required', 'min:5', 'max:100', 'regex:/^[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+$/'],
        ], [
            'instEdit.nombre.*' => 'Ingrese un nombre válido.',
            'instEdit.descripcion.*' => 'Ingrese una descripción válida.',
        ]);

        // convertir valores a máyusculas anted de actulizar
        $this->instEdit['nombre'] = mb_strtoupper($this->instEdit['nombre'], 'UTF-8');
        $this->instEdit['descripcion'] = mb_strtoupper($this->instEdit['descripcion'], 'UTF-8');

        $inst = Tipos_institucions::find($this->instEditId);
        $inst->update([
            'nombre' => $this->instEdit['nombre'],
            'descripcion' => $this->instEdit['descripcion'],
        ]);

        $this->reset(['instEditId', 'instEdit', 'openEditar']);
        $this->instituciones = Tipos_institucions::all();

    }

    public function destroy($instId)
    {   
        $inst = Tipos_institucions::where('id', $instId)->update(['estado' => '0']);
        $this->instituciones = Tipos_institucions::all();
    }

    public function reingresar($instId)
    {

        $inst = Tipos_institucions::where('id', $instId)->update(['estado' => '1']);
        $this->instituciones = Tipos_institucions::all();
    }


    public function render()
    {
        $tipoinst = Tipos_institucions::where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('descripcion', 'like', '%' . $this->search . '%')
            ->orderBy($this->sort, $this->direction)
            ->paginate(3);
        return view('livewire.tipo-institucion.tipo-institucion', compact('tipoinst'));
    }
}
