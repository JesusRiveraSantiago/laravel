@extends('app')
@section('titulo','Editar Persona')
@section('botones')
 <a class="btn btn-outline-light" href="{{route('personas.index')}}">Regresar</a>
@endsection

@section('contenido')

       <div class="row">

                    <div class="col-md-6 col-lg-4">

                        <div class="card border-secondary">

                            <div class="card-body">

                               
                
                                <form action="{{route('personas.update', $persona)}}" method="POST">
0
                                    @csrf
                                    @method('')

                                    <div class="mb-3">
                                        <label for="">Nombre</label>
                                        <input class="form-control" type="text" name="nombre" value="{{$persona->nombre}}">

                                    </div>

                                    <div class="mb-3">
                                        <label for="">Fecha Nacimiento</label>
                                        <input class="form-control" type="date" name="fecha" value="{{$persona->f_nacimiento}}">
                                    </div>
                                    
                                    <div class="mb-3">

                                        <label class="mb-2">Género</label>

                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="genero" id="gm" value="m" {{$persona->genero=='m' ? 'checked' : ''}}>
                                            <label class="form-check-label" for="gm">Masculino</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="genero" id="gf" value="f" {{$persona->genero=='f' ? 'checked' : ''}}>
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