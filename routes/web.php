<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('home');


//documento 
Route::livewire('/documentos','pages::documento.lista')
    ->middleware(['auth', 'verified'])
    ->middleware(['auth', 'checkEstado'])
    ->name('documentos');

Route::livewire('/misdocumentos','pages::documento.misdocumentos')
    ->middleware(['auth', 'verified'])
    ->middleware(['auth', 'checkEstado'])
    ->name('misdocumentos');

Route::livewire('/documentos/gestion','pages::documento.gestion')
    ->middleware(['auth', 'verified'])
    ->middleware(['auth', 'admin'])
    ->middleware(['auth', 'checkEstado'])
    ->name('documentos-gestion');

//compra
Route::livewire('/comprar/{documento}', 'pages::compra.compra-documento')
    ->middleware(['auth', 'verified'])
    ->middleware(['auth', 'checkEstado'])
    ->name('compra-documento');

Route::livewire('/compras','pages::compra.lista')
    ->middleware(['auth', 'verified'])
    ->middleware(['auth', 'admin'])
    ->middleware(['auth', 'checkEstado'])
    ->name('compras');

//usuario
Route::livewire('/usuarios','pages::usuario.lista')
    ->middleware(['auth', 'verified'])
    ->middleware(['auth', 'admin'])
    ->middleware(['auth', 'checkEstado'])
    ->name('usuarios');

Route::livewire('/usuario/historial','pages::usuario.historial')
    ->middleware(['auth', 'verified'])
    ->middleware(['auth', 'checkEstado'])
    ->name('usuariohistorial');

//dashboardAdmin
Route::livewire('/dashboardAdmin','pages::dashboard-admin')
    ->middleware(['auth', 'verified'])
    ->middleware(['auth', 'admin'])
    ->middleware(['auth', 'checkEstado'])
    ->name('dashboardAdmin');

//accesos
Route::livewire('/accesos','pages::acceso.lista')
    ->middleware(['auth', 'verified'])
    ->middleware(['auth', 'admin'])
    ->middleware(['auth', 'checkEstado'])
    ->name('accesos');

Route::livewire('dashboard', 'pages::dashboard')
    ->middleware(['auth', 'verified'])
    ->middleware(['auth', 'checkEstado'])
    ->name('dashboard');


require __DIR__.'/settings.php';
