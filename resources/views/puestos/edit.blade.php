@extends('layouts.app')

@section('content')

<h4>Editar Categoría del Puesto</h4>

<form action="{{ route('puestos.update', $puesto->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Código del Puesto</label>
        <input type="text" class="form-control" value="{{ $puesto->codigo }}" disabled>
    </div>

    <div class="mb-3">
        <label class="form-label">Categoría</label>
        <select name="categoria_puesto_id" class="form-select" required>
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}"
                    {{ $puesto->categoria_puesto_id == $categoria->id ? 'selected' : '' }}>
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-success">Guardar cambios</button>
    <a href="{{ route('puestos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

@endsection
