<?php

use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KeunggulanController;
use App\Http\Controllers\KlienController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestimoniController;


Route::resource('artikel', ArtikelController::class);
Route::resource('keunggulan', KeunggulanController::class);
Route::resource('layanan', LayananController::class);
Route::resource('galeri', GaleriController::class);
Route::resource('klien', KlienController::class);
Route::resource('profil', ProfilController::class);


Route::resource('project', ProjectController::class);
// Route::get('/project', [ProjectController::class, 'index'])->name('project.index');
// Route::get('/project/create', [ProjectController::class, 'create'])->name('project.create');
// Route::post('/project', [ProjectController::class, 'store'])->name('project.store');
// Route::get('/project/{project}', [ProjectController::class, 'show'])->name('project.show');
// Route::get('/project/{project}/edit', [ProjectController::class, 'edit'])->name('project.edit');
// Route::put('/project/{project}', [ProjectController::class, 'update'])->name('project.update');
// Route::patch('/project/{project}', [ProjectController::class, 'update']);
// Route::delete('/project/{project}', [ProjectController::class, 'destroy'])->name('project.destroy');

Route::get('testimoni-data', [TestimoniController::class, 'getData']);
Route::resource('testimoni', TestimoniController::class);

