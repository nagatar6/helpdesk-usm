<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Helpdesk TI Kampus</title>
    <style>
        body { font: 16px sans-serif; max-width: 960px; margin: 32px auto; padding: 0 16px; }
        label { display: block; margin-top: 12px; }
        input, textarea, select { max-width: 100%; padding: 4px 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        td, th { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .error { color: #a00; }
        nav { margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
        nav a { margin-right: 12px; }
        button { margin: 4px 0; padding: 6px 12px; cursor: pointer; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 13px; font-weight: bold; }
        .badge-open { background: #fee2e2; color: #991b1b; }
        .badge-in_progress { background: #fef3c7; color: #92400e; }
        .badge-resolved { background: #dcfce7; color: #166534; }
        .summary-box { background: #f8fafc; border: 1px solid #cbd5e1; padding: 10px 14px; margin: 12px 0; }
    </style>
</head>
<body>
    <nav>
        <div>
            <a href="{{ route('tickets.index') }}">Daftar tiket</a>
            <a href="{{ route('tickets.profil') }}">Profil pelapor</a>
        </div>
        <div>
            @auth
                <span>Masuk sebagai <strong>{{ auth()->user()->name }}</strong></span>
                <form method="post" action="{{ route('logout') }}" style="display:inline; margin-left: 8px;">
                    @csrf
                    <button type="submit">Keluar</button>
                </form>
            @endauth
        </div>
    </nav>

    @if(session('success'))
        <p role="status" style="color: #060; font-weight: bold;">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <ul class="error" role="alert">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @yield('content')
</body>
</html>