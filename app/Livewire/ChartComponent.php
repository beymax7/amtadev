<?php

namespace App\Livewire;

use App\Models\Consulta;
use App\Models\Prenatal;
use App\Models\Usuario;
use Livewire\Component;

class ChartComponent extends Component
{
    public $partos, $consultas, $pacientes;
    public function mount()
    {
        $this->partos = Prenatal::count();
        $this->consultas = Consulta::count();
        $this->pacientes = Usuario::whereDoesntHave('usuarios_Roles')->count();
    }

    public function render()
    {
        return view('livewire.chart-component', [
            'pacientes' => $this->pacientes,
            'partos' => $this->partos,
            'consultas' => $this->consultas
        ]);
    }
    
}
