@extends('layouts.app')

@section('content')

<h2 class="mb-4 fw-bold">Dashboard</h2>

<div class="row">

    <!-- MAPA DEL MERCADO (IZQUIERDA) -->
    <div class="col-md-8">
        <div class="card p-3 shadow-sm">
            <h5 class="fw-bold mb-3">Mapa de Puestos del Mercado</h5>

            <img
                src="{{ asset('img/mapa.jpeg') }}"
                alt="Mapa del Mercado"
                class="img-fluid rounded interactive-map"
            >
        </div>
    </div>

    <!-- TARJETAS (DERECHA) -->
    <div class="col-md-4">

        <a href="{{ route('puestos.index') }}" class="stat-card-link">
            <div class="card stat-card bg-amarillo mb-3">
                <div class="card-body">
                    <small>Total de Puestos</small>
                    <h3>{{ $totalPuestos }}</h3>
                </div>
            </div>
        </a>

        <a href="{{ route('puestos.index') }}" class="stat-card-link">
            <div class="card stat-card bg-verde mb-3">
                <div class="card-body">
                    <small>Puestos Disponibles</small>
                    <h3>{{ $puestosDisponibles }}</h3>
                </div>
            </div>
        </a>

        <a href="{{ route('puestos.index') }}" class="stat-card-link">
            <div class="card stat-card bg-rojo mb-3">
                <div class="card-body">
                    <small>Puestos Ocupados</small>
                    <h3>{{ $puestosOcupados }}</h3>
                </div>
            </div>
        </a>

        <a href="{{ route('puestos.index') }}" class="stat-card-link">
            <div class="card stat-card bg-gris mb-3">
                <div class="card-body">
                    <small>Puestos Clausurados</small>
                    <h3>{{ $puestosClausurados }}</h3>
                </div>
            </div>
        </a>

        <a href="/comerciantes" class="stat-card-link">
            <div class="card stat-card bg-amarillo mb-3">
                <div class="card-body">
                    <small>Total Comerciantes</small>
                    <h3>{{ $totalComerciantes }}</h3>
                </div>
            </div>
        </a>

        <a href="/pagos" class="stat-card-link">
            <div class="card stat-card bg-amarillo mb-3">
                <div class="card-body">
                    <small>Pagos Registrados</small>
                    <h4>S/ {{ number_format($totalPagos, 2) }}</h4>
                </div>
            </div>
        </a>

    </div>
</div>

@endsection
