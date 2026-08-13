@extends('layouts.app')

@section('content')

<h4 class="mb-3">Registrar Pago</h4>

@if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="/pagos">
    @csrf

    <div class="mb-3">
        <label class="form-label">Puesto Ocupado</label>
        <select name="puesto_id" class="form-control" required>
            <option value="">Seleccione un puesto</option>

            @foreach($puestos as $puesto)
                <option value="{{ $puesto->id }}">
                    {{ $puesto->codigo }} -
                    {{ $puesto->categoria->nombre }} -
                    {{ $puesto->comerciante->nombres }}
                    {{ $puesto->comerciante->apellidos }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Año</label>
        <input type="text" class="form-control" value="{{ now()->year }}" readonly>
    </div>

    <div class="mb-3">
        <label class="form-label">Monto</label>
        <input type="text" class="form-control" value="Automático según categoría" readonly>
    </div>

    <button class="btn btn-primary">
        Registrar Pago
    </button>

    <a href="/pagos" class="btn btn-secondary">
        Cancelar
    </a>
</form>

@endsection
