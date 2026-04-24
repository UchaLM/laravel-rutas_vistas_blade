<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $alumno = "Lucio Ucha";
    $esAdmin = true;
    
    return view('inicio', compact('alumno', 'esAdmin'));
})->name('inicio');

Route::get('/catalogo', function () {
    $insumos = [
        ['nombre' => 'Arduino Uno', 'precio' => 15000],
        ['nombre' => 'Estaño 100g', 'precio' => 3500],
        ['nombre' => 'Protoboard', 'precio' => 6000]
    ];
    
    return view('catalogo', compact('insumos'));
})->name('catalogo');

Route::get('/insumo/{id}', function ($id) {
    return view('detalle', compact('id'));
});