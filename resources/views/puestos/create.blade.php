@extends('layouts.app')

@section('content')

<h4>Registrar Puesto</h4>

<form method="POST" action="{{ route('puestos.store') }}">
    @csrf

    <!-- CÓDIGO DEL PUESTO -->
    <div class="mb-3">
        <label class="form-label">Código del Puesto</label>
        <select name="codigo" class="form-select" required>
            @foreach(config('puestos') as $bloque => $lista)
                <optgroup label="Bloque {{ $bloque }}">
                    @foreach($lista as $codigo)
                        <option value="{{ $codigo }}">{{ $codigo }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
    </div>

    <!-- ASIGNAR COMERCIANTE -->
    <div class="mb-3">
        <label>Asignar Comerciante (opcional)</label>
        <select name="comerciante_id" class="form-select">
            <option value="">-- Sin asignar --</option>
            @foreach($comerciantes as $c)
                <option value="{{ $c->id }}">
                    {{ $c->nombres }} {{ $c->apellidos }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- CATEGORÍA -->
    <div class="mb-3">
        <label>Categoría</label>
        <select name="categoria_puesto_id" class="form-select" required>
            <option value="">Seleccione</option>
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}">
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-success">Guardar</button>
    <a href="{{ route('puestos.index') }}" class="btn btn-secondary">Cancelar</a>

</form>

@endsection
