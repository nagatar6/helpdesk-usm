<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Helpdesk TI Kampus</title>
    <style>
        :root {
            --bg: #f1f5f9;
            --surface: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --danger: #dc2626;
            --radius: 12px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }
        nav {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 14px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        nav .nav-links {
            display: flex;
            align-items: center;
            gap: 18px;
        }
        nav a {
            color: var(--text);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            padding: 6px 10px;
            border-radius: 8px;
            transition: background 0.15s, color 0.15s;
        }
        nav a:hover {
            background: #eff6ff;
            color: var(--primary);
        }
        nav .user-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            color: var(--muted);
        }
        nav .user-bar strong { color: var(--text); }
        main {
            max-width: 960px;
            margin: 28px auto;
            padding: 28px 32px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
        }
        h1 {
            margin-top: 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text);
        }
        h2 {
            font-size: 18px;
            font-weight: 600;
            margin-top: 24px;
        }
        a { color: var(--primary); text-decoration: none; font-weight: 500; }
        a:hover { text-decoration: underline; }
        .summary-box {
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-open { background: #fee2e2; color: #991b1b; }
        .badge-in_progress { background: #fef3c7; color: #92400e; }
        .badge-resolved { background: #dcfce7; color: #166534; }
        form { margin-bottom: 18px; }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 12px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input:not([type]),
        select,
        textarea {
            display: block;
            width: 100%;
            max-width: 480px;
            margin-top: 5px;
            padding: 9px 12px;
            font-size: 14px;
            font-family: inherit;
            color: var(--text);
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        button {
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 9px 16px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.15s;
        }
        button:hover { background: var(--primary-hover); }
        nav button {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
            padding: 6px 12px;
            font-size: 13px;
        }
        nav button:hover {
            background: #fee2e2;
            color: #991b1b;
            border-color: #fecaca;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 18px 0;
            font-size: 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
        }
        thead { background: #f8fafc; }
        th {
            text-align: left;
            padding: 12px 14px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
        }
        td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--border);
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #f8fafc; }
        dl {
            display: grid;
            grid-template-columns: 140px 1fr;
            gap: 8px 16px;
            background: #f8fafc;
            padding: 16px;
            border-radius: 10px;
            border: 1px solid var(--border);
        }
        dt { color: var(--muted); font-size: 13px; }
        dd { margin: 0; font-weight: 500; }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
            font-weight: 500;
        }
        .error {
            color: var(--danger);
            font-size: 13px;
            margin: 4px 0 10px;
            font-weight: 500;
        }
        hr {
            border: none;
            border-top: 1px solid var(--border);
            margin: 24px 0;
        }
    </style>
</head>
<body>
    <nav>
        <div class="nav-links">
            <a href="{{ route('tickets.index') }}">Daftar Tiket</a>
            <a href="{{ route('tickets.profil') }}">Profil Pelapor</a>
        </div>
        @auth
            <div class="user-bar">
                <span>Masuk sebagai <strong>{{ auth()->user()->name }}</strong></span>
                <form method="post" action="{{ route('logout') }}" style="display:inline; margin:0;">
                    @csrf
                    <button type="submit">Keluar</button>
                </form>
            </div>
        @endauth
    </nav>

    <main>
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>