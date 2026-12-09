<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return 'Inicio de mi aplicación'; });
Route::get('/saludo', function () { return 'Hola desde mi primera ruta'; });
Route::get('/estado', function () { return 'Aplicación preparada'; });
