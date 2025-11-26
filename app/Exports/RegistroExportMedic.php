<?php

namespace App\Exports;

use App\Models\Consulta;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Excel;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class RegistroExportMedic implements Responsable, FromView, ShouldAutoSize, WithStyles
{
    use Exportable;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    private $fileName = 'Servicio_Medicina.xlsx';
    private $writerType = Excel::XLSX;
    private $filters;

    /**
     * @return \Illuminate\Support\Collection
     */
    public function view(): View
    {
        $consultas = Consulta::all(); // Obtener los datos de los prenatales
        $usuarios = Usuario::has('consultas')->filter($this->filters)->with('consultas')->get();

        // Calcular edad para cada usuario
        $calcularEdad = function ($fechaNacimiento) {
            return \Carbon\Carbon::parse($fechaNacimiento)->age;
        };

        return view('exportarConsultas.consultas', [
            'consultas' => $consultas,
            'usuarios' => $usuarios,
            'calcularEdad' => $calcularEdad,
        ]);
    }

    public function styles(Worksheet $sheet)
    {   
        $sheet->setTitle('Servicio_Medicina');

        $headerStyleArray = [
            'font' => ['bold' => true],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'DFF0D8'], // Fondo de color verde suave
            ],
        ];

        $dataStyleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ];

        // Aplicar el estilo a las filas de encabezado
        $sheet->getStyle('A1:L3')->applyFromArray($headerStyleArray);
        $sheet->getStyle('G2:L2')->applyFromArray($headerStyleArray);

        // Aplicar el estilo a las filas de datos
        $startRow = 4; // Comienza desde la fila donde comienzan los datos
        $endRow = $sheet->getHighestRow();
        $sheet->getStyle("A{$startRow}:L{$endRow}")->applyFromArray($dataStyleArray);

        // Alinear al centro todas las celdas
        $sheet->getStyle($sheet->calculateWorksheetDimension())->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($sheet->calculateWorksheetDimension())->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    }
}
