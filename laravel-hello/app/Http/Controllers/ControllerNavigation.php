<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ControllerNavigation extends Controller
{
    //


    public function home(){
         return view('modules.navigation.home');
      

    }
    public function config(){
            return view('modules.navigation.config');

    }

    public function perfil(){
        return view('modules.navigation.perfil');

    }
}
