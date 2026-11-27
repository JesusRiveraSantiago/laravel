<?php

use App\Http\Controllers\ControllerNavigation;
use App\Http\Controllers\ControllerPersonas;
use Illuminate\Support\Facades\Route;




Route::get('/',[ControllerNavigation::class, 'home']) -> name('home');
Route::get('/config',[ControllerNavigation::class, 'config']) -> name('config');
Route::get('/perfil',[ControllerNavigation::class, 'perfil']) -> name('perfil');

Route::resource('personas',ControllerPersonas::class);


