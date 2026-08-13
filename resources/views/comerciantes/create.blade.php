<!DOCTYPE html>
@extends('layouts.app')

@section('content')

<h1>Registrar Comerciante</h1>

{{-- MOSTRAR ERRORES --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="/comerciantes" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nombres</label>
        <input type="text" name="nombres" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Apellidos</label>
        <input type="text" name="apellidos" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">DNI</label>
        <input type="text" name="dni" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Dirección</label>
        <input type="text" name="direccion" class="form-control">
    </div>

    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="/comerciantes" class="btn btn-secondary">Cancelar</a>
</form>

@endsection
