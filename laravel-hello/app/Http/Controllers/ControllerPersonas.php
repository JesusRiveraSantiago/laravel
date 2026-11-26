<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;

class ControllerPersonas extends Controller
{
    public function index(){

       $data = Persona::all();
       

        return view('modules.personas.index', compact('data'));

    }

    public function create(){
        return view('modules.personas.create');
        
    }
}
