@extends('layouts.app')

@section('content')

<h3 class="mb-3">Editar Comerciante</h3>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('comerciantes.update', $comerciante->id) }}" 
      method="POST" 
      enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nombres</label>
        <input type="text" name="nombres" class="form-control"
               value="{{ $comerciante->nombres }}" required>
    </div>

    <div class="mb-3">
        <label>Apellidos</label>
        <input type="text" name="apellidos" class="form-control"
               value="{{ $comerciante->apellidos }}" required>
    </div>

    <div class="mb-3">
        <label>DNI</label>
        <input type="text" name="dni" class="form-control"
               value="{{ $comerciante->dni }}" required>
    </div>

    <div class="mb-3">
        <label>Teléfono</label>
        <input type="text" name="telefono" class="form-control"
               value="{{ $comerciante->telefono }}">
    </div>

    <div class="mb-3">
        <label>Dirección</label>
        <input type="text" name="direccion" class="form-control"
               value="{{ $comerciante->direccion }}">
    </div>

    <hr>

    <div class="mb-3">
        <label>Documento Sanitario (PDF / JPG / PNG)</label>
        <input type="file" name="documento_sanitario" class="form-control">
    </div>

    @if($comerciante->documento_sanitario)
        <p>
            Documento actual:
            <a href="{{ asset('storage/'.$comerciante->documento_sanitario) }}"
               target="_blank">
               Ver documento
            </a>
        </p>
    @endif

    <button class="btn btn-primary">Actualizar</button>
    <a href="{{ route('comerciantes.index') }}" class="btn btn-secondary">
        Cancelar
    </a>
</form>

@endsection
