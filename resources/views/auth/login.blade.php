<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – ServisKu</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f0f13; --surface: #18181f; --border: #2e2e3a;
            --accent: #6c63ff; --text: #e8e8f0; --text-muted: #7a7a8c;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: grid;
            place-items: center;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content:'';
            position:absolute; inset:0;
            background: radial-gradient(ellipse 70% 50% at 50% -10%, rgba(108,99,255,0.25), transparent);
            pointer-events:none;
        }
        .login-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2.5rem 2.8rem;
            width: 100%;
            max-width: 400px;
            position: relative;
            z-index: 1;
        }
        .login-logo {
            font-family: 'Syne', sans-serif;
            font-size: 1.7rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 0.25rem;
        }
        .login-logo span { color: var(--accent); }
        .login-sub {
            text-align: center;
            color: var(--text-muted);
            font-size: 0.85rem;
            margin-bottom: 2rem;
        }
        .form-group { margin-bottom: 1rem; }
        label { display: block; font-size: 0.82rem; font-weight: 500; color: var(--text-muted); margin-bottom: 0.4rem; }
        input {
            width: 100%;
            background: #22222c;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0.65rem 0.9rem;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            transition: border-color 0.2s;
        }
        input:focus { outline:none; border-color: var(--accent); }
        .btn-login {
            width: 100%;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.75rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: background 0.2s;
        }
        .btn-login:hover { background: #5a52e0; }
        .alert-error {
            background: rgba(255,71,87,0.1);
            border: 1px solid rgba(255,71,87,0.3);
            color: #ff6b7a;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }
        .hint {
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--border);
            font-size: 0.78rem;
            color: var(--text-muted);
        }
        .hint p { margin-bottom: 0.3rem; }
        .hint code {
            background: #22222c;
            padding: 1px 6px;
            border-radius: 4px;
            color: #9b8fff;
        }
        .tracking-link {
            display: block;
            text-align: center;
            margin-top: 1.25rem;
            color: var(--text-muted);
            font-size: 0.82rem;
            text-decoration: none;
        }
        .tracking-link:hover { color: var(--accent); }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="login-logo">📱 <span>Servis</span>Ku</div>
        <p class="login-sub">Sistem Manajemen Servis HP</p>

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="email@servis.com" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">Masuk →</button>
        </form>

        <div class="hint">
            <p>📋 <strong>Akun Demo:</strong></p>
            <p>Layanan: <code>layanan@servis.com</code> / <code>password</code></p>
            <p>Teknisi: <code>teknisi@servis.com</code> / <code>password</code></p>
        </div>

        <a href="{{ route('tracking.index') }}" class="tracking-link">🔍 Cek status servis tanpa login →</a>
    </div>
</body>
</html>
