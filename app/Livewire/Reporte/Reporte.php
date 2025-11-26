<?php

namespace App\Livewire\Reporte;

use App\Exports\RegistroExport;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Reporte extends Component
{
    use WithPagination;

    public $filters = [
        'fromDate' => '',
        'toDate' => '',
    ];

    public function generateReport()
    {
        return (new RegistroExport($this->filters));
    }


    public function calcularEdad($fechaNacimiento)
    {
        $fechaNacimiento = Carbon::parse($fechaNacimiento);
        $edad = $fechaNacimiento->diffInYears(Carbon::now());
        return $edad;
    }

    public function render()
    {

        // Inicializar la consulta con usuarios que tienen registros en la tabla prenatals
        $paciente = Usuario::has('prenatals')->with(['prenatals.registradoPor.usuario'])->filter($this->filters)->paginate(2);

        return view('livewire.reporte.reporte', compact('paciente'));
    }
}
