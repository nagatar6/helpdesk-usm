@extends('layouts.app')

@section('content')
    <h1>Buat tiket</h1>

    <form method="post" action="{{ route('tickets.store') }}">
        @include('tickets._form')
    </form>

    <p><a href="{{ route('tickets.index') }}">Kembali ke daftar</a></p>
@endsection