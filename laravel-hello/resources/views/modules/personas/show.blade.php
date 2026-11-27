@extends('app')
@section('titulo','Registrar Persona')
@section('botones')
 <a class="btn btn-outline-light" href="{{route('personas.index')}}">Regresar</a>
@endsection

@section('contenido')

       <div class="row">

                    <div class="col-md-6 col-lg-4">

                        <div class="card border-secondary">

                            <div class="card-body">
                
                                <p><b>Nombre:</b> {{$persona->nombre}} </p>
                                <p><b>Fecha de Nacimiento:</b> {{$persona->f_nacimiento}} </p>
                                <p><b>Genero:</b> {{$persona->genero}} </p>
                          

                            </div>
                
                        </div>

                    </div>

                </div>

@endsection