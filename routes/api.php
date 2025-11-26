<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/enf', function (Request $request) {

    $search = $request->search;

    return \App\Models\Enfermedad::where('nombre', 'like', "%{$search}%")->get();
})->name('api.enfermedad.index');

// para las graficas USUARIO
Route::get('/usuarios', function () {
    return \App\Models\Usuario::whereDoesntHave('usuarios_Roles')->select(['nacimiento', 'genero'])->get();
})->name('api.usuarios.index');

// para la gradica de enfermedades
Route::get('/report/enfermedades', function () {
    $report = DB::table('enfermedades')
        ->leftJoin('consultas_enfermedades', 'enfermedades.id', '=', 'consultas_enfermedades.enf_id')
        ->select('enfermedades.nombre', DB::raw('COUNT(consultas_enfermedades.enf_id) as count'))
        ->groupBy('enfermedades.id', 'enfermedades.nombre')
        ->get();

    return response()->json($report);
})->name('api.report.enfermedades');

// Ruta para el reporte prenatal
Route::get('/report/prenatal', function () {
    $report = DB::table('prenatals')
        ->select(
            DB::raw('SUM(control_prenatal) as control_prenatal_count'),
            DB::raw('SUM(parto_establecimiento) as parto_establecimiento_count'),
            DB::raw('SUM(parto_domicilio) as parto_domicilio_count'),
            DB::raw('SUM(control_nacido) as control_nacido_count'),
            DB::raw('SUM(control_madre) as control_madre_count'),
            DB::raw('SUM(deceso_nacido) as deceso_nacido_count'),
            DB::raw('SUM(deceso_madre) as deceso_madre_count'),
            DB::raw('SUM(ref_cont) as ref_cont_count'),
            DB::raw('SUM(prevencion) as prevencion_count')
        )
        ->first();

    return response()->json($report);
})->name('api.report.prenatal');