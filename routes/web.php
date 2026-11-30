<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\HistorialMedicoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\DisponibilidadMedicoController;
use App\Http\Controllers\ReporteController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    // PANEL DEL ADMINISTRADOR
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('rol:administrador')->name('dashboard');

    // PANEL DEL MÉDICO
    Route::get('/dashboard-medico', function () {
        return view('dashboard-medico');
    })->middleware('rol:medico')->name('dashboard.medico');

    // PANEL DEL PACIENTE
    Route::get('/dashboard-paciente', function () {
        return view('dashboard-paciente');
    })->middleware('rol:paciente')->name('dashboard.paciente');

    // PANEL DEL RECEPCIONISTA
    Route::get('/dashboard-recepcionista', function () {
        return view('dashboard-recepcionista');
    })->middleware('rol:recepcionista')->name('dashboard.recepcionista');

    // PERFIL
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // RUTAS DEL PACIENTE
    Route::middleware('rol:paciente')->group(function () {

        Route::get('/paciente/solicitar-cita', [CitaController::class, 'solicitar'])
            ->name('citas.paciente.solicitar');

        Route::post('/paciente/solicitar-cita', [CitaController::class, 'guardarSolicitud'])
            ->name('citas.paciente.guardar');

        // CONSULTAR HORARIOS DISPONIBLES DEL MÉDICO
        Route::get('/paciente/horarios-disponibles', [CitaController::class, 'horariosDisponibles'])
            ->name('citas.horarios-disponibles');

        Route::get('/paciente/mis-citas', [CitaController::class, 'misCitas'])
            ->name('citas.paciente');

        Route::get('/paciente/citas/{id}/reagendar', [CitaController::class, 'formularioReagendar'])
            ->name('citas.paciente.reagendar');

        Route::put('/paciente/citas/{id}/reagendar', [CitaController::class, 'reagendar'])
            ->name('citas.paciente.actualizar');

        Route::patch('/paciente/citas/{id}/cancelar', [CitaController::class, 'cancelarPaciente'])
            ->name('citas.paciente.cancelar');

        // CONSULTAR HISTORIAL MÉDICO
        Route::get('/paciente/historial-medico', [HistorialMedicoController::class, 'index'])
            ->name('historial.paciente');

        // DESCARGAR HISTORIAL MÉDICO EN PDF
        Route::get('/paciente/historial-medico/descargar', [HistorialMedicoController::class, 'descargar'])
            ->name('historial.descargar');
    });

    // RUTAS DEL MÉDICO
    Route::middleware('rol:medico')->group(function () {

        Route::get('/medico/mis-citas', [MedicoController::class, 'misCitas'])
            ->name('medico.mis-citas');

        Route::get('/medico/mis-pacientes', [MedicoController::class, 'misPacientes'])
            ->name('medico.mis-pacientes');

        Route::get('/medico/citas/{id}/consulta', [HistorialMedicoController::class, 'create'])
            ->name('consultas.create');

        Route::post('/medico/citas/{id}/consulta', [HistorialMedicoController::class, 'store'])
            ->name('consultas.store');
    });

    // RUTAS DEL RECEPCIONISTA
    Route::middleware('rol:recepcionista')->group(function () {

        Route::get('/recepcionista/pacientes', [PacienteController::class, 'indexRecepcionista'])
            ->name('recepcionista.pacientes.index');

        Route::get('/recepcionista/pacientes/crear', [PacienteController::class, 'createRecepcionista'])
            ->name('recepcionista.pacientes.create');

        Route::post('/recepcionista/pacientes', [PacienteController::class, 'store'])
            ->name('recepcionista.pacientes.store');

        Route::get('/recepcionista/medicos', [MedicoController::class, 'indexRecepcionista'])
            ->name('recepcionista.medicos.index');

        Route::get('/recepcionista/citas', [CitaController::class, 'gestionRecepcionista'])
            ->name('recepcionista.citas');

        Route::patch('/recepcionista/citas/{id}/confirmar', [CitaController::class, 'confirmar'])
            ->name('recepcionista.citas.confirmar');

        Route::patch('/recepcionista/citas/{id}/cancelar', [CitaController::class, 'cancelar'])
            ->name('recepcionista.citas.cancelar');

        Route::get('/recepcionista/calendario', [CitaController::class, 'calendarioRecepcionista'])
            ->name('recepcionista.calendario');

        Route::get('/recepcionista/calendario/eventos', [CitaController::class, 'eventosCalendario'])
            ->name('recepcionista.calendario.eventos');

        Route::get('/recepcionista/medicos/{medico}/disponibilidad', [CitaController::class, 'disponibilidadMedico'])
            ->name('recepcionista.medicos.disponibilidad');

        Route::get('/recepcionista/registrar-cita', [CitaController::class, 'formularioRegistroRecepcionista'])
            ->name('recepcionista.citas.crear');

        Route::post('/recepcionista/registrar-cita', [CitaController::class, 'registrarDesdeRecepcion'])
            ->name('recepcionista.citas.guardar');
    });

    // RUTAS DEL ADMINISTRADOR
    Route::middleware('rol:administrador')->group(function () {

        // INFORMES
        Route::get('/reportes', [ReporteController::class, 'index'])
            ->name('reportes.index');

        // DESCARGAR INFORMES EN EXCEL
        Route::get('/reportes/exportar', [ReporteController::class, 'exportar'])
            ->name('reportes.exportar');

        Route::resource('pacientes', PacienteController::class);
        Route::resource('medicos', MedicoController::class);
        Route::resource('citas', CitaController::class);
        Route::resource('usuarios', UsuarioController::class);
    });

    // DISPONIBILIDADES: ADMINISTRADOR Y RECEPCIONISTA
    Route::middleware('rol:administrador,recepcionista')->group(function () {

        Route::resource('disponibilidades-medicos', DisponibilidadMedicoController::class)
            ->names('disponibilidades-medicos');
    });
});

require __DIR__.'/auth.php';
