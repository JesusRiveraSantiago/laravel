<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/personas', function(){
return view('modules.personas.index');
})->name('personas.index');


Route::get('/personas/create', function(){
return view('modules.personas.create');
})->name('personas.create');



