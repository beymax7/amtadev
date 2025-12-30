<?php

use App\Http\Controllers\ReporteController;
use App\Livewire\Paciente\Paciente;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    // Si el usuario está autenticado, ir al dashboard; si no, al login
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
});

Route::middleware([
    'auth:sanctum', config('jetstream.auth_session'), 'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('vista.charts');
    })->name('dashboard');
    Route::get('/tipomedicamento', function () {
        return view('vista.tipoMedicamento');
    })->name('tipoMedicamento');
    Route::get('/usuario', function () {
        return view('vista.usuario');
    })->name('usuario');

    Route::get('/roles', function () {
        return view('vista.roles');
    })->name('roles');

    Route::get('/usuarioroles', function () {
        return view('vista.usuarioroles');
    })->name('usuarioroles');

    Route::get('/tipoinstitucion', function () {
        return view('vista.tipoinstitucion');
    })->name('tipoinstitucion');

    Route::get('/institucion', function () {
        return view('vista.institucion');
    })->name('institucion');

    Route::get('/medicamento', function () {
        return view('vista.medicamento');
    })->name('medicamento');

    Route::get('/paciente', function () {
        return view('vista.paciente');
    })->name('paciente');
    // Route::get('/paciente', function () {
    //     return view('vista.paciente', ['paciente' => Paciente::class]);
    // })->name('paciente');

    Route::get('/enfermedad', function () {
        return view('vista.enfermedad');
    })->name('enfermedad');

    Route::get('/responsable', function () {
        return view('vista.responsable');
    })->name('responsable');

    Route::get('/prestador', function () {
        return view('vista.prestador');
    })->name('prestador');

    Route::get('/pdf/{id}', [Paciente::class, 'reportePdf'])->name('pdf');

    Route::get('/reporte/export', [ReporteController::class, 'export'])->name('reporte.export');
    Route::get('/reporteDos/export', [ReporteController::class, 'import'])->name('reporte.import');
});
