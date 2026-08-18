@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4">Editar solicitud #{{ $solicitud->id }}</h1>

    <form method="POST" action="{{ route('solicitudes.update', $solicitud) }}">
        @csrf
        @method('PUT')
        @include('solicitudes._form')
    </form>
@endsection