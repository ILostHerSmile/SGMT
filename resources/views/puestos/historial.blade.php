@extends('layouts.app')

@section('content')

<h4>Historial del Puesto {{ $puesto->codigo }}</h4>

<a href="{{ route('puestos.index') }}" class="btn btn-secondary mb-3">
    Volver
</a>

@if($puesto->historial->count() > 0)

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Comerciante</th>
            <th>Fecha Inicio</th>
            <th>Fecha Fin</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>
        @foreach($puesto->historial as $hist)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                {{ $hist->comerciante
                    ? $hist->comerciante->nombres.' '.$hist->comerciante->apellidos
                    : '—'
                }}
            </td>
            <td>{{ $hist->fecha_inicio }}</td>
            <td>{{ $hist->fecha_fin ?? '—' }}</td>
            <td>{{ $hist->accion }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@else
<div class="alert alert-info">
    Este puesto no tiene historial registrado.
</div>
@endif

@endsection
