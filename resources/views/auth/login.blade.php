@extends('layouts.app')

@section('content')
    <h1>Masuk Helpdesk</h1>

    <form method="post" action="{{ route('login.store') }}">
        @csrf
        <label>
            Email
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        </label>

        <label>
            Password
            <input type="password" name="password" required autocomplete="current-password">
        </label>

        <button type="submit">Masuk</button>
    </form>

    <p style="margin-top: 16px; color: #555; font-size: 14px;">
        Akun demo lokal: <code>alya@example.test</code> atau <code>bima@example.test</code> (password: <code>Latihan-123!</code>)
    </p>
@endsection