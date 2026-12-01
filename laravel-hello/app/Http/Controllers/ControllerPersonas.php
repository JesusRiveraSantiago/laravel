<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;

class ControllerPersonas extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        $data = Persona::all();
        return view('modules.personas.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('modules.personas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        $item= new Persona();
        $item ->  nombre= $request->nombre;
        $item ->  f_nacimiento= $request->fecha;
        $item ->  genero= $request->genero;
        

       $item->save();

       return redirect() ->route('personas.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Persona $persona)
    {
        //

        return view('modules.personas.show', compact('persona'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Persona $persona)
    {
        //
     return view('modules.personas.edit', compact('persona'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Persona $persona)
    {
        //

        return redirect() ->route('personas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Persona $persona)
    {
        //

        return redirect() ->route('personas.index');
    }
}
