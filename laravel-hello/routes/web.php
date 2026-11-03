<?php

use App\Http\Controllers\ControllerNavigation;
use Illuminate\Support\Facades\Route;




Route::get('/',[ControllerNavigation::class, 'home']) -> name('home');
Route::get('/config',[ControllerNavigation::class, 'config']) -> name('config');
Route::get('/perfil',[ControllerNavigation::class, 'perfil']) -> name('perfil');

Route::get('/personas', function(){
return view('modules.personas.index');
})->name('personas.index');


Route::get('/personas/create', function(){
return view('modules.personas.create');
})->name('personas.create');



