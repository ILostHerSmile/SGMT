@extends('layouts.app')

@section('content')

<h4>Kardex de Pagos</h4>

@if($comerciante)
    <p>
        <strong>Comerciante:</strong>
        {{ $comerciante->nombres }} {{ $comerciante->apellidos }}
    </p>
@endif

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Año</th>
            <th>Puesto</th>
            <th>Monto (S/)</th>
            <th>Boleta</th>
            <th>Fecha de Pago</th>
        </tr>
    </thead>

    <tbody>
        @forelse($pagos as $pago)
            <tr>
                <td>{{ $pago->anio }}</td>
                <td>{{ $pago->puesto->codigo }}</td>
                <td>S/ {{ number_format($pago->monto, 2) }}</td>
                <td>{{ $pago->nro_boleta }}</td>
                <td>{{ \Carbon\Carbon::parse($pago->fecha_pago)->format('d/m/Y H:i') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">
                    No existen pagos registrados
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<a href="/pagos" class="btn btn-secondary">
    Volver
</a>

@endsection
