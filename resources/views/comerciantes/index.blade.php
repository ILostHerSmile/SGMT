@extends('layouts.app')

@section('content')

<h1>Listado de Comerciantes</h1>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<a href="/comerciantes/create" class="btn btn-primary mb-3">
    Registrar nuevo comerciante
</a>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombres</th>
            <th>Apellidos</th>
            <th>DNI</th>
            <th>Teléfono</th>
            <th>Dirección</th>
            <th>Puesto</th>
            <th>Inspección</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    @foreach($comerciantes as $comerciante)
    <tr>
        <td>{{ $comerciante->id }}</td>
        <td>{{ $comerciante->nombres }}</td>
        <td>{{ $comerciante->apellidos }}</td>
        <td>{{ $comerciante->dni }}</td>
        <td>{{ $comerciante->telefono }}</td>
        <td>{{ $comerciante->direccion }}</td>
        <td>{{ $comerciante->puesto->codigo ?? '—' }}</td>

        {{-- COLUMNA INSPECCIÓN --}}
        <td class="text-center">
            @if($comerciante->documento_sanitario)
                <a href="{{ asset('storage/'.$comerciante->documento_sanitario) }}" 
                   target="_blank">
                    📄
                </a>
            @else
                —
            @endif
        </td>
        

        {{-- COLUMNA ACCIONES --}}
        <td class="text-center">

    {{-- EDITAR --}}
    <a href="{{ route('comerciantes.edit', $comerciante->id) }}" 
       class="btn btn-sm btn-warning me-1"
       title="Editar comerciante">
        ✏️
    </a>

    {{-- ELIMINAR --}}
    <form action="{{ route('comerciantes.destroy', $comerciante->id) }}"
          method="POST"
          class="d-inline"
          onsubmit="return confirm('¿Está seguro de eliminar este comerciante?');">

        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-sm btn-danger"
                title="Eliminar comerciante">
            🗑️
        </button>
    </form>

</td>

    </tr>
    @endforeach
</tbody>

</table>

@endsection

