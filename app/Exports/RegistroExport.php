<?php

namespace App\Exports;

use App\Models\Prenatal;
use App\Models\Usuario;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Excel;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RegistroExport implements WithCustomStartCell, Responsable, FromView, ShouldAutoSize, WithStyles
{
    use Exportable;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    private $fileName = 'Servicio_Parto.xlsx';
    private $writerType = Excel::XLSX;
    private $filters;
    
    public function view(): View
    {
        $prenatales = Prenatal::all(); // Obtener los datos de los prenatales
        $usuarios = Usuario::has('prenatals')->filter($this->filters)->with('prenatals')->get();

        // Calcular edad para cada usuario
        $calcularEdad = function ($fechaNacimiento) {
            return \Carbon\Carbon::parse($fechaNacimiento)->age;
        };

        return view('exportarPrenatals.prenatals', [
            'prenatales' => $prenatales,
            'usuarios' => $usuarios,
            'calcularEdad' => $calcularEdad,
        ]);
    }

    public function startCell(): string
    {
        return 'A1';
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->setTitle('Servicio_Parto');

        $headerStyleArray = [
            'font' => [
                'bold' => true,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'DFF0D8', // Fondo de color verde suave
                ],
            ],
        ];

        $dataStyleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ];

        // Apply the style to the header rows
        $sheet->getStyle('A1:T3')->applyFromArray($headerStyleArray);
        $sheet->getStyle('G2:P2')->applyFromArray($headerStyleArray);

        // Apply the style to the data rows
        $startRow = 4; // Start from the row where data begins
        $endRow = $sheet->getHighestRow();
        $sheet->getStyle("A{$startRow}:T{$endRow}")->applyFromArray($dataStyleArray);

        // Center align all cells
        $sheet->getStyle($sheet->calculateWorksheetDimension())->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($sheet->calculateWorksheetDimension())->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
    }
}
