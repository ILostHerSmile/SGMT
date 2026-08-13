@extends('layouts.app')

@section('content')

<h4>Asignar Comerciante al Puesto {{ $puesto->codigo }}</h4>

<form method="POST" action="{{ route('puestos.asignar', $puesto->id) }}">
    @csrf

    <div class="mb-3">
        <label>Comerciante</label>
        <select name="comerciante_id" class="form-control" required>
            <option value="">Seleccione un comerciante</option>
            @foreach($comerciantes as $comerciante)
                <option value="{{ $comerciante->id }}">
                    {{ $comerciante->nombres }} {{ $comerciante->apellidos }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-success">Asignar</button>
    <a href="{{ route('puestos.index') }}" class="btn btn-secondary">Cancelar</a>

</form>

@endsection
