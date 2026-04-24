@extends('layouts.app')

@section('titulo', 'Catálogo de Insumos')

@section('contenido')
    <h2>Lista de Insumos</h2>
    
    <ul>
        @forelse($insumos as $insumo)
            <li>
                {{ $loop->iteration }}. {{ $insumo['nombre'] }} - ${{ $insumo['precio'] }}
            </li>
        @empty
            <li>No hay insumos cargados en el sistema</li>
        @endforelse
    </ul>
@endsection