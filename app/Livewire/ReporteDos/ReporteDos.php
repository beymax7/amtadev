<?php

namespace App\Livewire\ReporteDos;

use App\Exports\RegistroExport;
use App\Exports\RegistroExportMedic;
use App\Models\Usuario;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class ReporteDos extends Component
{
    use WithPagination;

    public $filters = [
        'fromDate' => '',
        'toDate' => '',
    ];

    public function calcularEdad($fechaNacimiento)
    {
        $fechaNacimiento = Carbon::parse($fechaNacimiento);
        $edad = $fechaNacimiento->diffInYears(Carbon::now());
        return $edad;
    }


    public function generateReport()
    {
        return (new RegistroExportMedic($this->filters));
    }
    public function render()
    {
        $paciente = Usuario::has('consultas')->with(['consultas.usuario'])->filter($this->filters)->paginate(2);
        return view('livewire.reporte-dos.reporte-dos', compact('paciente'));
    }
}
