<?php

namespace App\Livewire\TipoMedicamento;

use App\Models\TipoMedicamento as ModelsTipoMedicamento;
use Livewire\Component;
use Livewire\WithPagination;

class TipoMedicamento extends Component
{
    use WithPagination;
    // propiedades
    public $openCrear = false;
    public $openEditar = false;
    public $nombre, $descripcion;
    public $medicamento;

    // para editar
    public $medEdit=[
        'nombre' =>'',
        'descripcion' =>''
        
    ];
    public $tipoMed;

    // propiedades para buscar
    public $search;
    public $sort = 'id';
    public $direction = 'desc';

    public $medEditId = [
        'nombre' =>'',
        'descripcion' =>''
    ];

    // para resetear la tabla al momento de crear
    public function resetForm()
    {
        $this->reset(['nombre', 'descripcion', 'openCrear']);
    }

    public function mount()
    {
        $this->tipoMed = ModelsTipoMedicamento::all();
    }

    public function save()
    {
        ModelsTipoMedicamento::create(
            $this->only('nombre', 'descripcion')
        );
        $this->reset(['nombre', 'descripcion', 'openCrear']);
        $this->tipoMed = ModelsTipoMedicamento::all();
    }

    public function edit($medId)
    {   
        $this->openEditar = true; 

        // para update
        $this->medEditId = $medId;

        $med = ModelsTipoMedicamento::find($medId);
        $this->medEdit['nombre'] = $med->nombre;
        $this->medEdit['descripcion'] = $med->descripcion;
    }

    public function update()
    {
        $medic = ModelsTipoMedicamento::find($this->medEditId);
        $medic->update([
            'nombre' => $this->medEdit['nombre'],
            'descripcion' => $this->medEdit['descripcion'],
        ]);

        $this->reset(['medEditId', 'medEdit', 'openEditar']);
        $this->medicamento = ModelsTipoMedicamento::all();
    }

    public function destroy($medId)
    {
        $medic = ModelsTipoMedicamento::find($medId);
        $medic->delete();
        $this->medicamento = ModelsTipoMedicamento::all();
    }

    // ordenan la tabla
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

    // para resetear la paginacion
    public function updatingSearch(){
        $this->resetPage();
    }

    public function render()
    {
        $tipoMedics = ModelsTipoMedicamento::where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('descripcion', 'like', '%' . $this->search . '%')
            ->orderBy($this->sort, $this->direction)
            ->paginate(10);
        return view('livewire.tipo-medicamento.tipo-medicamento', compact('tipoMedics'));
    }
}
