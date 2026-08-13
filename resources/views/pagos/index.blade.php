@extends('layouts.app')

@section('content')

<h4 class="mb-3">Módulo de Pagos</h4>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


@if(auth()->user()->role === 'CAJERO')
    <a href="{{ url('/pagos/create') }}" class="btn btn-success mb-3">
        Registrar nuevo pago
    </a>
@endif


<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Boleta</th>
            <th>Comerciante</th>
            <th>Puesto</th>
            <th>Año</th>
            <th>Monto (S/)</th>
            <th>Fecha</th>
            <th style="width: 200px;">Acciones</th>
        </tr>
    </thead>

    <tbody>
        @forelse($pagos as $pago)
            <tr>
                <td>{{ $pago->id }}</td>

                <td>{{ $pago->nro_boleta }}</td>

                <td>
                    {{ $pago->comerciante->nombres }}
                    {{ $pago->comerciante->apellidos }}
                </td>

                <td>{{ $pago->puesto->codigo }}</td>

                <td>{{ $pago->anio }}</td>

                <td>S/ {{ number_format($pago->monto, 2) }}</td>

                <td>
                    {{ \Carbon\Carbon::parse($pago->fecha_pago)->format('d/m/Y H:i') }}
                </td>

                <td>
                    <a href="{{ route('pagos.boleta', $pago->id) }}"
                       class="btn btn-sm btn-danger mb-1"
                       target="_blank">
                        Generar Boleta
                    </a>

                    <a href="{{ route('pagos.kardex', $pago->comerciante_id) }}"
                       class="btn btn-sm btn-info">
                        Kardex
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center">
                    No hay pagos registrados
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
<div class="d-flex justify-content-end gap-2 mt-3">
    <a href="{{ route('reportes.pagos') }}"
       class="btn btn-outline-dark">
        📄 Reporte de Pagos
    </a>

    <a href="{{ route('reportes.morosos') }}"
       class="btn btn-outline-danger">
        ⚠ Comerciantes sin Pago
    </a>
</div>

@endsection
