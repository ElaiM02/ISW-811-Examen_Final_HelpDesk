@extends('layouts.app')

@php
    $estados = ['pending' => 'Pendiente', 'in_progress' => 'En proceso', 'resolved' => 'Resuelta'];
@endphp

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Solicitudes de soporte</h1>
        <a href="{{ route('solicitudes.create') }}" class="btn btn-success">Nueva solicitud</a>
    </div>

    <form method="GET" action="{{ route('solicitudes.index') }}" class="row g-2 mb-4">
        <div class="col-auto">
            <select name="category_id" class="form-select">
                <option value="">Todas las categorías</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <select name="status" class="form-select">
                <option value="">Todos los estados</option>
                @foreach ($estados as $valor => $etiqueta)
                    <option value="{{ $valor }}" @selected(request('status') === $valor)>{{ $etiqueta }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Filtrar</button>
            <a href="{{ route('solicitudes.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </form>

    <table class="table table-bordered table-striped bg-white align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Categoría</th>
                <th>Estado</th>
                <th>Fecha de creación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($solicitudes as $solicitud)
                <tr>
                    <td>{{ $solicitud->id }}</td>
                    <td>{{ $solicitud->title }}</td>
                    <td>{{ $solicitud->category->name }}</td>
                    <td>{{ $estados[$solicitud->status] }}</td>
                    <td>{{ $solicitud->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('solicitudes.edit', $solicitud) }}" class="btn btn-sm btn-warning">Editar</a>

                        <form action="{{ route('solicitudes.destroy', $solicitud) }}" method="POST"
                              class="d-inline"
                              onsubmit="return confirm('¿Eliminar la solicitud #{{ $solicitud->id }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No hay solicitudes registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection