@extends('layouts.app')

@section('titulo', 'Inicio del Sistema')

@section('contenido')
    <h1>Bienvenido, {{ $alumno }}</h1>

    @if($esAdmin)
        <p style="color: green;"><strong>Tienes permisos de edición</strong></p>
    @else
        <p style="color: red;"><strong>Modo de solo lectura</strong></p>
    @endif
@endsection