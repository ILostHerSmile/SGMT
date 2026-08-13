@extends('layouts.app')

@section('content')

<h4>Editar Categoría</h4>

<form method="POST" action="{{ route('categorias_puestos.update', $categoria->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" value="{{ $categoria->nombre }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Precio Base (S/)</label>
        <input type="number" step="0.01" name="precio_base" value="{{ $categoria->precio_base }}" class="form-control" required>
    </div>

    <button class="btn btn-success">Actualizar</button>
    <a href="{{ route('categorias_puestos.index') }}" class="btn btn-secondary">Cancelar</a>

</form>

@endsection
