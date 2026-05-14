<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoLocações — Entrar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:      #0d0d0f;
            --surface: #141417;
            --card:    #1a1a1f;
            --border:  #2a2a32;
            --accent:  #e8c547;
            --text:    #f0ede8;
            --muted:   #6b6b78;
            --danger:  #e05555;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ── LEFT PANEL ── */
        .left {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 3rem;
            background:
                linear-gradient(160deg, rgba(232,197,71,.08) 0%, transparent 50%),
                var(--surface);
            border-right: 1px solid var(--border);
            overflow: hidden;
        }

        .left-bg {
            position: absolute;
            inset: 0;
            background:
                repeating-linear-gradient(
                    90deg,
                    transparent,
                    transparent 79px,
                    rgba(255,255,255,.025) 80px
                ),
                repeating-linear-gradient(
                    0deg,
                    transparent,
                    transparent 79px,
                    rgba(255,255,255,.025) 80px
                );
        }

        .left-circle {
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(232,197,71,.12) 0%, transparent 70%);
            top: -80px;
            left: -80px;
        }

        .left-content { position: relative; z-index: 1; }

        .brand {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 4.5rem;
            letter-spacing: 4px;
            line-height: 1;
            margin-bottom: 1rem;
        }

        .brand span { color: var(--accent); }

        .tagline {
            font-size: 0.95rem;
            color: var(--muted);
            font-style: italic;
            font-weight: 300;
            line-height: 1.7;
            max-width: 320px;
            margin-bottom: 2.5rem;
        }

        .stat-row {
            display: flex;
            gap: 2.5rem;
        }

        .stat-item strong {
            display: block;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            color: var(--accent);
            letter-spacing: 1px;
        }

        .stat-item span {
            font-size: 0.78rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        /* ── RIGHT PANEL ── */
        .right {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 2rem;
        }

        .login-box {
            width: 100%;
            max-width: 380px;
        }

        .login-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            letter-spacing: 1px;
            margin-bottom: 0.35rem;
        }

        .login-sub {
            color: var(--muted);
            font-size: 0.875rem;
            margin-bottom: 2rem;
        }

        /* ── ERRORS ── */
        .alert-error {
            background: rgba(224,85,85,.1);
            border: 1px solid rgba(224,85,85,.3);
            border-left: 3px solid var(--danger);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            color: #f09090;
            margin-bottom: 1.5rem;
        }

        /* ── FORM ── */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            margin-bottom: 1.1rem;
        }

        label {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
        }

        input {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            padding: 0.75rem 1rem;
            width: 100%;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(232,197,71,.1);
        }

        input::placeholder { color: var(--muted); }

        .field-error {
            font-size: 0.78rem;
            color: var(--danger);
        }

        .btn-login {
            width: 100%;
            padding: 0.85rem;
            background: var(--accent);
            color: #0d0d0f;
            border: none;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 0.5rem;
            letter-spacing: 0.03em;
            transition: opacity 0.2s, transform 0.1s;
        }

        .btn-login:hover  { opacity: 0.88; }
        .btn-login:active { transform: scale(0.98); }

        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0;
            color: var(--muted);
            font-size: 0.75rem;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        @media (max-width: 768px) {
            body { grid-template-columns: 1fr; }
            .left { display: none; }
        }
    </style>
</head>
<body>

    <!-- Right panel -->
    <div class="right">
        <div class="login-box">
            <h1 class="login-title">Bem-vindo de volta</h1>
            <p class="login-sub">Entre com suas credenciais para acessar o sistema.</p>

            @if($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="seu@email.com"
                        autocomplete="email"
                    >
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input
                        type="password"
                        id="senha"
                        name="senha"
                        placeholder="••••••••"
                        autocomplete="current-password"
                    >
                    @error('senha')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-login">Entrar no sistema</button>
            </form>
        </div>
    </div>
</body>
</html>