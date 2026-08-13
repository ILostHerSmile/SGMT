@extends('layouts.app')

@section('content')

<h4>Puestos del Mercado</h4>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<a href="{{ route('puestos.create') }}" class="btn btn-primary mb-3">
    Asignar Puesto
</a>
<a href="{{ route('categorias_puestos.index') }}" class="btn btn-secondary mb-3">
    Categorías de Puestos
</a>



<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Código</th>
            <th>Categoría</th>
            <th>Estado</th>
            <th style="width: 180px;">Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach($puestos as $puesto)
        <tr>
            <td>{{ $puesto->id }}</td>
            <td>{{ $puesto->codigo }}</td>
            <td>{{ $puesto->categoria?->nombre }}</td>
            <td>
                @if($puesto->estado == 'DISPONIBLE')
                    <span class="badge bg-success">Disponible</span>
                @elseif($puesto->estado == 'OCUPADO')
                    <span class="badge bg-danger">Ocupado</span>
                @else
                    <span class="badge bg-secondary">Clausurado</span>
                @endif
            </td>

            <!-- ACCIONES -->
            <td>
                <a href="{{ route('puestos.edit', $puesto->id) }}"
                class="btn btn-sm btn-secondary mb-1">
                    Editar
                </a>

                {{-- HISTORIAL SIEMPRE --}}
                <a href="{{ route('puestos.historial', $puesto->id) }}"
                class="btn btn-sm btn-info mb-1">
                    Historial
                </a>

                {{-- SI DISPONIBLE --}}
                @if($puesto->estado == 'DISPONIBLE')
                    <a href="{{ route('puestos.asignar.form', $puesto->id) }}"
                    class="btn btn-sm btn-success mb-1">
                        Asignar
                    </a>

                    <form action="{{ route('puestos.clausurar', $puesto->id) }}"
                        method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-warning mb-1">
                            Clausurar
                        </button>
                    </form>
                @endif

                {{-- SI OCUPADO --}}
                @if($puesto->estado == 'OCUPADO')
                    <form action="{{ route('puestos.liberar', $puesto->id) }}"
                        method="POST"
                        class="d-inline"
                        onsubmit="return confirm('¿Desea liberar este puesto?')">
                        @csrf
                        <button class="btn btn-sm btn-warning mb-1">
                            Liberar
                        </button>
                    </form>

                    <form action="{{ route('puestos.clausurar', $puesto->id) }}"
                        method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-danger mb-1">
                            Clausurar
                        </button>
                    </form>
                @endif

                {{-- SI CLAUSURADO --}}
                @if($puesto->estado == 'CLAUSURADO')
                    <form action="{{ route('puestos.reabrir', $puesto->id) }}"
                        method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-secondary mb-1">
                            Reabrir
                        </button>
                    </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
