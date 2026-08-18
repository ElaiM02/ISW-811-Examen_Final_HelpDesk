@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4">Nueva solicitud</h1>

    <form method="POST" action="{{ route('solicitudes.store') }}">
        @csrf
        @include('solicitudes._form')
    </form>
@endsection