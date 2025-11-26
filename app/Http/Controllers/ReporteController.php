<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function export()
    {
        return view('reports.export');
    }

    public function import()
    {
        return view('reports.import');
    }
}
