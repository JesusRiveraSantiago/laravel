@extends('app')
@section('titulo','Lista de Personas')
@section('botones')
 <a class="btn btn-outline-light" href="{{route('personas.create')}}">+ Nueva</a>
@endsection

@section('contenido')

<div class="row">

                <div class="col-sm-12">

                    <div class="card border-secondary">

                        <div class="card-body">
            
                            <table class="datatable table table-hover">

                                <thead class="bg-dark text-white">
                                    <tr>
                                        <th>#</th>
                                        <th>Nombre</th>
                                        <th>Fecha Nacimiento</th>
                                        <th>Género</th>
                                        <th style="width: 20px;">Ver</th>
                                        <th style="width: 20px;">Editar</th>
                                        <th style="width: 20px;">Eliminar</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    
                                    @foreach ($data as $item)
                                        
                                   

                                    <tr>
                                        <td>{{$item->id_persona}}</td>
                                        <td>{{$item->nombre}}</td>
                                        <td>{{$item->f_nacimiento}}</td>
                                        <td>{{$item->genero}}</td>
                                        <td>
                                            <a class="btn btn-sm btn-info" href="{{route('personas.show',$item)}}">Ver</a>
                                        </td>
                                        <td>
                                            <a class="btn btn-sm btn-warning" href="">Editar</a>
                                        </td>
                                        <td>
                                            <form action="">
                                                <button class="btn btn-sm btn-danger">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>

                                     @endforeach

                                </tbody>

                            </table>

                        </div>
            
                    </div>

                </div>

            </div>

@endsection