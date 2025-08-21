<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\DocenteMedicoController;
use App\Http\Controllers\EvaluacionFisicaController;
use App\Http\Controllers\HistoriaClinicaController;
use App\Http\Controllers\MovilidadController;
use App\Http\Controllers\MusculaturaController;
use App\Http\Controllers\PosturaEvaluacionController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\PosturaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/historia-clinica', function () {
    return view('historia_clinica.historia_clinica');
})->name('historia.clinica');

Route::get('/Postura', function () {
    return view('historia_clinica.Postura');
})->name('Postura');

Route::get('/musculatura', function () {
    return view('historia_clinica.musculatura');
})->name('musculatura');

Route::get('/mobilidad', function () {
    return view('historia_clinica.mobilidad');
})->name('mobilidad');

Route::get('/evaluacionfisica', function () {
    return view('historia_clinica.evaluacionfisica');
})->name('evaluacionfisica');

Route::get('/cita', function () {
    return view('cita.cita');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:super-admin'])->group(function () {
    Route::resource('administradores', AdministradorController::class);
    Route::put('/administradores/{administradore}/password', [AdministradorController::class, 'updatePassword'])->name('administradores.password.update');
});

Route::middleware(['auth', 'role:admin|super-admin'])->group(function () {
    Route::resource('pacientes', PacienteController::class)->except(['index', 'show']);
    Route::put('/pacientes/{paciente}/password', [PacienteController::class, 'updatePassword'])->name('pacientes.password.update');

    Route::resource('estudiantes', EstudianteController::class);
    Route::put('/estudiantes/{estudiante}/password', [EstudianteController::class, 'updatePassword'])->name('estudiantes.password.update');

    Route::resource('docente-medicos', DocenteMedicoController::class);
    Route::put('/docente-medicos/{docente_medico}/password', [DocenteMedicoController::class, 'updatePassword'])->name('docente-medicos.password.update');
});

Route::middleware(['auth', 'role:admin|super-admin|estudiante|docente-medico'])->group(function () {
    Route::resource('pacientes', PacienteController::class)->only(['index', 'show', 'create', 'store', 'edit', 'update', 'destroy']);
});

Route::middleware(['auth', 'role:admin|super-admin|docente-medico'])->group(function () {
    Route::resource('estudiantes', EstudianteController::class)->only(['index', 'show', 'create', 'store', 'edit', 'update', 'destroy']);
});

Route::middleware(['auth', 'role:paciente'])->group(function () {
    Route::get('/citas', [CitaController::class, 'create'])->name('historia_clinica.citas');
    Route::post('/citas', [CitaController::class, 'store'])->name('citas.store');
});

require __DIR__.'/auth.php';

Route::prefix('historia-clinica')->name('historia.')->group(function () {
    Route::get('/', [HistoriaClinicaController::class, 'mostrarFormulario'])->name('nueva');
    Route::get('/{expediente}', [HistoriaClinicaController::class, 'mostrarFormulario'])->name('formulario');
    Route::post('/guardar', [HistoriaClinicaController::class, 'guardar'])->name('guardar');
});
Route::get('/descargar/{expediente}', [HistoriaClinicaController::class, 'descargarPdf'])->name('descargar');

Route::prefix('postura')->name('postura.')->group(function () {
    Route::get('/', [PosturaController::class, 'mostrarFormulario'])->name('mostrar');
    Route::post('/guardar', [PosturaController::class, 'guardar'])->name('guardar');
    Route::get('/descargar/{archivo}', [PosturaController::class, 'descargarPdf'])->name('descargar');
});

Route::prefix('musculatura')->name('musculatura.')->group(function () {
    Route::get('/', [MusculaturaController::class, 'mostrarFormulario'])->name('mostrar');
    Route::post('/guardar', [MusculaturaController::class, 'guardar'])->name('guardar');
    Route::get('/descargar/{archivo}', [MusculaturaController::class, 'descargarPdf'])->name('descargar');
});

Route::prefix('movilidad')->name('movilidad.')->group(function () {
    Route::get('/', [MovilidadController::class, 'mostrarFormulario'])->name('mostrar');
    Route::post('/guardar', [MovilidadController::class, 'guardar'])->name('guardar');
    Route::get('/descargar/{archivo}', [MovilidadController::class, 'descargarPdf'])->name('descargar');
});

Route::prefix('evaluacionfisica')->name('evaluacionfisica.')->group(function () {
    Route::get('/', [EvaluacionFisicaController::class, 'mostrarFormulario'])->name('mostrar');
    Route::post('/guardar', [EvaluacionFisicaController::class, 'guardar'])->name('guardar');
    Route::get('/descargar/{archivo}', [EvaluacionFisicaController::class, 'descargarPdf'])->name('descargar');
});
