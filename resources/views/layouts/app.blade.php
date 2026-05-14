<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AutoLocações')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0d0d0f;
            --surface:   #141417;
            --card:      #1a1a1f;
            --border:    #2a2a32;
            --accent:    #e8c547;
            --accent2:   #f0a500;
            --text:      #f0ede8;
            --muted:     #6b6b78;
            --danger:    #e05555;
            --success:   #4caf82;
            --radius:    10px;
            --font-display: 'Bebas Neue', sans-serif;
            --font-body:    'DM Sans', sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--font-body);
            font-size: 15px;
            line-height: 1.6;
            min-height: 100vh;
        }

        /* ── NAV ── */
        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            height: 64px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-logo {
            font-family: var(--font-display);
            font-size: 1.7rem;
            letter-spacing: 2px;
            color: var(--accent);
        }

        .nav-logo span { color: var(--text); }

        .nav-links {
            display: flex;
            gap: 0.25rem;
            list-style: none;
        }

        .nav-links a {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 1rem;
            border-radius: var(--radius);
            color: var(--muted);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: color 0.2s, background 0.2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--text);
            background: var(--border);
        }

        .nav-links a.active { color: var(--accent); }

        /* ── MAIN ── */
        main { padding: 2rem; max-width: 1200px; margin: 0 auto; }

        /* ── PAGE HEADER ── */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid var(--border);
        }

        .page-header h1 {
            font-family: var(--font-display);
            font-size: 2.4rem;
            letter-spacing: 1px;
            color: var(--text);
            line-height: 1;
        }

        .page-header p { color: var(--muted); font-size: 0.875rem; margin-top: 0.3rem; }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.55rem 1.25rem;
            border-radius: var(--radius);
            border: none;
            cursor: pointer;
            font-family: var(--font-body);
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            transition: opacity 0.2s, transform 0.1s;
        }

        .btn:active { transform: scale(0.97); }
        .btn:hover  { opacity: 0.88; }

        .btn-primary  { background: var(--accent);  color: #0d0d0f; }
        .btn-ghost    { background: var(--border);   color: var(--text); }
        .btn-danger   { background: var(--danger);   color: #fff; }
        .btn-success  { background: var(--success);  color: #fff; }
        .btn-sm       { padding: 0.35rem 0.85rem; font-size: 0.8rem; }

        /* ── ALERTS ── */
        .alert {
            padding: 0.85rem 1.1rem;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
            border-left: 3px solid;
        }

        .alert-error   { background: rgba(224,85,85,.12);  border-color: var(--danger);  color: #f09090; }
        .alert-success { background: rgba(76,175,130,.12); border-color: var(--success); color: #7dcfaa; }

        /* ── CARDS ── */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
        }

        /* ── FORM ── */
        .form-grid { display: grid; gap: 1.1rem; }
        .form-grid-2 { grid-template-columns: 1fr 1fr; }
        .form-grid-3 { grid-template-columns: 1fr 1fr 1fr; }

        .field { display: flex; flex-direction: column; gap: 0.4rem; }

        label {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
        }

        input, select {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            color: var(--text);
            font-family: var(--font-body);
            font-size: 0.9rem;
            padding: 0.65rem 0.9rem;
            transition: border-color 0.2s;
            width: 100%;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--accent);
        }

        input::placeholder { color: var(--muted); }

        .field-error {
            font-size: 0.78rem;
            color: var(--danger);
            margin-top: 0.15rem;
        }

        /* ── TABLE ── */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
            text-align: left;
            padding: 0 1rem 0.85rem;
            border-bottom: 1px solid var(--border);
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
        }

        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: rgba(255,255,255,.025); }

        tbody td {
            padding: 0.9rem 1rem;
            font-size: 0.88rem;
            vertical-align: middle;
        }

        /* ── STATUS BADGES ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.2rem 0.65rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .badge-disponivel { background: rgba(76,175,130,.15); color: var(--success); }
        .badge-agendado   { background: rgba(232,197,71,.15);  color: var(--accent);  }
        .badge-ativo      { background: rgba(76,175,130,.15);  color: var(--success); }
        .badge-concluido  { background: rgba(107,107,120,.15); color: var(--muted);   }

        /* ── MODAL ── */
        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.7);
            backdrop-filter: blur(4px);
            z-index: 200;
            align-items: center;
            justify-content: center;
        }

        .modal-backdrop.open { display: flex; }

        .modal {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 2rem;
            width: 100%;
            max-width: 520px;
            animation: modalIn 0.2s ease;
        }

        @keyframes modalIn {
            from { opacity: 0; transform: translateY(12px) scale(.97); }
            to   { opacity: 1; transform: none; }
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .modal-header h2 {
            font-family: var(--font-display);
            font-size: 1.5rem;
            letter-spacing: 0.5px;
        }

        .modal-close {
            background: var(--border);
            border: none;
            color: var(--muted);
            width: 30px; height: 30px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            display: flex; align-items: center; justify-content: center;
            transition: color 0.2s;
        }

        .modal-close:hover { color: var(--text); }

        @media (max-width: 768px) {
            main { padding: 1.25rem; }
            .form-grid-2, .form-grid-3 { grid-template-columns: 1fr; }
            nav { padding: 0 1rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @hasSection('no-nav')
    @else
    <nav>
        <div class="nav-logo">AUTO<span>LOC</span></div>
        <ul class="nav-links">
            <li>
                <a href="{{ route('dashboard.index') }}"
                   class="{{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
                    &#9632; Frota
                </a>
            </li>
            <li>
                <a href="{{ route('aluguel.index') }}"
                   class="{{ request()->routeIs('aluguel.*') ? 'active' : '' }}">
                    &#9632; Aluguéis
                </a>
            </li>
        </ul>
    </nav>
    @endif

    <main>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>