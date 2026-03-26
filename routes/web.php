<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SectorController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'dashboard'])
        ->name('dashboard');
Route::get('/', function () {
        return view('welcome');
});
// ⚠️ Must be BEFORE Route::resource('students', ...)
Route::get('students/stats', [StudentController::class, 'stats'])
        ->name('students.stats');
Route::resource("sectors", SectorController::class);
Route::resource("schools", SchoolController::class);
Route::resource("students", StudentController::class);
// Routes pour la gestion des inscriptions
Route::get('students/{student}/modules', [InscriptionController::class, 'index'])
        ->name('inscriptions.index');
Route::post('students/{student}/modules', [InscriptionController::class, 'store'])
        ->name('inscriptions.store');
Route::delete('students/{student}/modules/{module}', [InscriptionController::class, 'destroy'])
        ->name('inscriptions.destroy');
Route::patch('students/{student}/modules/{module}/note', [InscriptionController::class, 'updateNote'])
        ->name('inscriptions.updateNote');
