<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::post('/usuarios', [AdminController::class, 'guardar'])->name('usuarios.guardar');
Route::get('/login', [AdminController::class, 'vistaLogin'])->name('login');
Route::post('/login', [AdminController::class, 'login'])->name('login.procesar');

Route::middleware('auth')->group(function () {
    // Ruta de registro
    Route::get('/', [AdminController::class, 'inicio'])->name('registro');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    // Rutas para materias
    Route::get('/materias', [AdminController::class, 'vistaMaterias'])->name('materias');
    Route::post('/materia', [AdminController::class, 'saveMaterias'])->name('materias.guardar');
    Route::delete('/materia/{id}', [AdminController::class, 'deleteMateria'])->name('delete.materia');
    Route::get('/registro-materia/{id}', [AdminController::class, 'registroMateria'])->name('edit.materia');
    Route::put('/registro-materia/{id}', [AdminController::class, 'updateMateria'])->name('update.materia');

    // Rutas para horarios
    Route::get ('/horarios', [AdminController::class, 'vistaHorarios'])->name('horarios');
    Route::post('/horario', [AdminController::class, 'saveHorarios'])->name('horarios.guardar');
    Route::delete('/horario/{id}', [AdminController::class, 'deleteHorario'])->name('delete.horario');
    Route::get('/registro-horario/{id}', [AdminController::class, 'registroHorario'])->name('edit.horario');
    Route::put('/registro-horario/{id}', [AdminController::class, 'updateHorario'])->name('update.horario');

    // Rutas para grupos
    Route::get('/grupos', [AdminController::class, 'vistaGrupos'])->name('grupos');
    Route::post('/grupo', [AdminController::class, 'saveGrupos'])->name('grupos.guardar');
    Route::get('/grupo/{id}', [AdminController::class, 'showGrupo'])->name('grupos.show');
    Route::get('/registro-grupo/{id}', [AdminController::class, 'registroGrupo'])->name('edit.grupo');
    Route::put('/grupo/{id}', [AdminController::class, 'updateGrupo'])->name('update.grupo');
    Route::delete('/grupo/{id}', [AdminController::class, 'deleteGrupo'])->name('delete.grupo');

    // Rutas para inscripciones
    Route::get('/inscripciones', [AdminController::class, 'vistaInscripciones'])->name('inscripciones');
    Route::post('/inscripcion', [AdminController::class, 'saveInscripcion'])->name('inscripciones.guardar');
    Route::delete('/inscripcion/{id}', [AdminController::class, 'deleteInscripcion'])->name('delete.inscripcion');

    // Rutas para calificaciones
    Route::get('/calificaciones', [AdminController::class, 'vistaCalificaciones'])->name('calificaciones');
    Route::put('/calificacion/{grupoId}/{usuarioId}', [AdminController::class, 'updateCalificacion'])->name('update.calificacion');

    // Rutas para tareas (maestro)
    Route::get('/tareas', [AdminController::class, 'vistaTareas'])->name('tareas');
    Route::get('/tareas/crear', [AdminController::class, 'vistaCrearTarea'])->name('tareas.crear');
    Route::post('/tareas', [AdminController::class, 'saveTarea'])->name('tareas.guardar');
    Route::get('/tareas/{id}/editar', [AdminController::class, 'editTarea'])->name('tareas.editar');
    Route::put('/tareas/{id}', [AdminController::class, 'updateTarea'])->name('tareas.actualizar');
    Route::delete('/tareas/{id}', [AdminController::class, 'deleteTarea'])->name('tareas.eliminar');
    Route::get('/tareas/{id}/entregas', [AdminController::class, 'vistaEntregas'])->name('tareas.entregas');
    Route::put('/entregas/{id}/revisar', [AdminController::class, 'marcarRevisada'])->name('entregas.revisar');
    Route::get('/entregas/{id}/ver', [AdminController::class, 'verEntrega'])->name('entregas.ver');

    // Rutas para tareas (alumno)
    Route::get('/mis-tareas', [AdminController::class, 'vistaAlumnoTareas'])->name('alumno.tareas');
    Route::get('/mis-tareas/{id}', [AdminController::class, 'vistaAlumnoTareaDetalle'])->name('alumno.tarea.detalle');
    Route::post('/mis-tareas/{id}/entregar', [AdminController::class, 'subirEntrega'])->name('alumno.tarea.entregar');
});

