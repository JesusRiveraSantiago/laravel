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
                
                                <form action="{{route('personas.store')}}" method="POST">

                                    @csrf

                                    <div class="mb-3">
                                        <label for="">Nombre</label>
                                        <input class="form-control" type="text" name="nombre">

                                    </div>

                                    <div class="mb-3">
                                        <label for="">Fecha Nacimiento</label>
                                        <input class="form-control" type="date" name="fecha">
                                    </div>
                                    
                                    <div class="mb-3">

                                        <label class="mb-2">Género</label>

                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="genero" id="gm" value="m" checked>
                                            <label class="form-check-label" for="gm">Masculino</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="genero" id="gf" value="f">
                                            <label class="form-check-label" for="gf">Femenino</label>
                                        </div>
                                    </div>

                                    <hr>

                                    <button class="btn btn-primary">Guardar</button>

                                </form>

                            </div>
                
                        </div>

                    </div>

                </div>

@endsection