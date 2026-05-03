<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Piksel - Manajemen')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f0f13;
            --surface: #18181f;
            --surface2: #22222c;
            --border: #2e2e3a;
            --accent: #6c63ff;
            --accent2: #ff6b6b;
            --green: #2ecc71;
            --yellow: #f1c40f;
            --text: #e8e8f0;
            --text-muted: #7a7a8c;
            --radius: 12px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }

        /* NAVBAR */
        .navbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            position: sticky;
            top: 0;
            z-index: 100;
            gap: 1rem;
        }
        .navbar-brand {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.3rem;
            color: var(--text);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-shrink: 0;
        }
        .navbar-brand span { color: var(--accent); }

        .navbar-center { display: flex; align-items: center; gap: 0.5rem; }

        /* Tombol nav aktif */
        .nav-link {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.4rem 0.9rem; border-radius: 8px;
            font-size: 0.82rem; font-weight: 500;
            color: var(--text-muted); text-decoration: none;
            border: 1px solid transparent;
            transition: all 0.15s;
        }
        .nav-link:hover { background: var(--surface2); color: var(--text); }
        .nav-link.active {
            background: rgba(108,99,255,0.12);
            border-color: rgba(108,99,255,0.3);
            color: #9b8fff;
        }
        .nav-link.user-mgmt {
            background: rgba(241,196,15,0.08);
            border-color: rgba(241,196,15,0.2);
            color: #f1c40f;
        }
        .nav-link.user-mgmt:hover {
            background: rgba(241,196,15,0.15);
        }

        .navbar-right { display: flex; align-items: center; gap: 0.75rem; flex-shrink: 0; }
        .nav-user { display: flex; align-items: center; gap: 0.5rem; font-size: 0.82rem; color: var(--text-muted); }
        .nav-role-badge {
            background: var(--accent); color: white;
            padding: 2px 10px; border-radius: 20px;
            font-size: 0.72rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.5px;
        }
        .nav-role-badge.layanan { background: #2ecc71; color: #0f1a14; }

        /* BUTTONS */
        .btn {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.5rem 1.1rem; border-radius: 8px;
            font-family: 'DM Sans', sans-serif; font-size: 0.875rem;
            font-weight: 500; cursor: pointer; border: none;
            text-decoration: none; transition: all 0.2s;
        }
        .btn-primary { background: var(--accent); color: white; }
        .btn-primary:hover { background: #5a52e0; }
        .btn-danger  { background: #ff4757; color: white; }
        .btn-danger:hover { background: #e03e4e; }
        .btn-ghost   { background: transparent; color: var(--text-muted); border: 1px solid var(--border); }
        .btn-ghost:hover { background: var(--surface2); color: var(--text); }
        .btn-sm { padding: 0.3rem 0.75rem; font-size: 0.8rem; }

        /* STATUS BADGE */
        .badge { display: inline-flex; align-items: center; gap: 0.3rem; padding: 3px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; letter-spacing: 0.3px; white-space: nowrap; }
        .badge-diterima            { background: rgba(241,196,15,0.15);  color: #f1c40f; border: 1px solid rgba(241,196,15,0.3); }
        .badge-antri               { background: rgba(230,126,34,0.15);  color: #e67e22; border: 1px solid rgba(230,126,34,0.3); }
        .badge-proses_cek          { background: rgba(52,152,219,0.15);  color: #3498db; border: 1px solid rgba(52,152,219,0.3); }
        .badge-proses_perbaikan    { background: rgba(108,99,255,0.15);  color: #6c63ff; border: 1px solid rgba(108,99,255,0.3); }
        .badge-proses              { background: rgba(155,89,182,0.15);  color: #9b59b6; border: 1px solid rgba(155,89,182,0.3); }
        .badge-selesai             { background: rgba(46,204,113,0.15);  color: #2ecc71; border: 1px solid rgba(46,204,113,0.3); }
        .badge-selesai_ambil       { background: rgba(39,174,96,0.15);   color: #27ae60; border: 1px solid rgba(39,174,96,0.3); }
        .badge-selesai_belum_ambil { background: rgba(26,188,156,0.15);  color: #1abc9c; border: 1px solid rgba(26,188,156,0.3); }
        .badge-batal               { background: rgba(255,71,87,0.12);   color: #ff4757; border: 1px solid rgba(255,71,87,0.3); }

        /* CONTAINER */
        .container { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; }
        .page-title { font-family: 'Syne', sans-serif; font-size: 1.6rem; font-weight: 700; }
        .page-subtitle { color: var(--text-muted); font-size: 0.875rem; margin-top: 2px; }

        /* CARD */
        .card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; }
        .card-header { padding: 1rem 1.25rem; border-bottom: 1px solid var(--border); font-weight: 600; font-size: 0.9rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
        .card-body { padding: 1.25rem; }

        /* TABLE */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th { padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid var(--border); }
        tbody tr { border-bottom: 1px solid var(--border); transition: background 0.15s; }
        tbody tr:hover { background: var(--surface2); }
        tbody tr:last-child { border-bottom: none; }
        td { padding: 0.85rem 1rem; font-size: 0.875rem; vertical-align: middle; }

        /* FORM */
        .form-group { margin-bottom: 1.1rem; }
        label { display: block; font-size: 0.82rem; font-weight: 500; color: var(--text-muted); margin-bottom: 0.4rem; }
        input, textarea, select {
            width: 100%; background: var(--surface2); border: 1px solid var(--border);
            border-radius: 8px; padding: 0.6rem 0.9rem;
            color: var(--text); font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem; transition: border-color 0.2s;
        }
        input:focus, textarea:focus, select:focus { outline: none; border-color: var(--accent); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-error { color: var(--accent2); font-size: 0.8rem; margin-top: 4px; }

        /* ALERT */
        .alert { padding: 0.85rem 1.1rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1rem; }
        .alert-success { background: rgba(46,204,113,0.1); border: 1px solid rgba(46,204,113,0.3); color: #2ecc71; }
        .alert-error   { background: rgba(255,71,87,0.1);  border: 1px solid rgba(255,71,87,0.3);  color: #ff4757; }

        /* PAGINATION */
        .pagination { display: flex; flex-wrap: wrap; gap: 0.35rem; justify-content: center; margin-top: 1.5rem; }
        .pagination a, .pagination span, .pagination .active span {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 0.4rem 0.75rem; border-radius: 6px; font-size: 0.85rem;
            border: 1px solid var(--border); color: var(--text-muted);
            text-decoration: none; background: var(--surface);
        }
        .pagination a:hover { background: var(--surface2); color: var(--text); border-color: var(--accent); }
        .pagination .active { display: inline-flex; }
        .pagination .active span { background: var(--accent); color: white; border-color: var(--accent); }

        .logout-form { display: inline; }

        /* HAMBURGER */
        .hamburger {
            display: none;
            flex-direction: column;
            justify-content: center;
            gap: 5px;
            padding: 7px 8px;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 6px;
            cursor: pointer;
        }
        .hamburger span {
            display: block; width: 20px; height: 2px;
            background: var(--text-muted); border-radius: 2px;
            transition: all 0.2s;
        }
        .hamburger.open span:nth-child(1) { transform: rotate(45deg) translate(5px, 5px); }
        .hamburger.open span:nth-child(2) { opacity: 0; }
        .hamburger.open span:nth-child(3) { transform: rotate(-45deg) translate(5px, -5px); }

        /* MOBILE NAV */
        .mobile-nav {
            display: none;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0.5rem 1rem 0.75rem;
            position: sticky;
            top: 64px;
            z-index: 99;
        }
        .mobile-nav.open { display: block; }
        .mobile-nav a {
            display: flex; align-items: center; gap: 0.5rem;
            padding: 0.7rem 0.75rem; color: var(--text);
            text-decoration: none; font-size: 0.9rem;
            border-radius: 8px; margin-bottom: 2px;
        }
        .mobile-nav a:hover { background: var(--surface2); }
        .mobile-nav a.active { background: rgba(108,99,255,0.12); color: #9b8fff; }
        .mobile-nav a.yellow { color: #f1c40f; }
        .mobile-nav-sep { height: 1px; background: var(--border); margin: 0.4rem 0; }

        @media(max-width:768px) {
            .form-grid { grid-template-columns: 1fr; }
            .page-header { flex-direction: column; align-items: flex-start; gap: 0.75rem; }
            .navbar-center { display: none; }
            .hamburger { display: flex; }
            .container { padding: 1rem; }
            .nav-name { display: none; }
            .page-title { font-size: 1.25rem; }
            table td, table th { padding: 0.6rem 0.75rem; font-size: 0.82rem; }
        }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar">
    {{-- Brand --}}
    <a href="{{ auth()->user()?->isTeknisi() ? route('teknisi.dashboard') : route('layanan.dashboard') }}" class="navbar-brand">
        <img src="{{ asset('images/logoputih.png') }}" alt="Logo" style="display:block;margin:0 auto auto;width:120px;">
    </a>

    {{-- Nav tengah – hanya teknisi --}}
    @auth
    @if(auth()->user()->isTeknisi())
    <div class="navbar-center">
        <a href="{{ route('teknisi.dashboard') }}"
           class="nav-link {{ request()->routeIs('teknisi.*') && !request()->routeIs('admin.*') ? 'active' : '' }}">
            🔧 Dashboard
        </a>
        <a href="{{ route('admin.users.index') }}"
           class="nav-link user-mgmt {{ request()->routeIs('admin.*') ? 'active' : '' }}">
            👥 Manajemen User
        </a>
    </div>
    @endif
    @endauth

    {{-- Hamburger (mobile only) --}}
    @auth
    <button class="hamburger" id="hamburger" onclick="toggleMobileNav()" aria-label="Menu">
        <span></span><span></span><span></span>
    </button>
    @endauth

    {{-- Kanan: info user + logout --}}
    <div class="navbar-right">
        @auth
        <div class="nav-user">
            <span class="nav-name">{{ auth()->user()->name }}</span>
            <span class="nav-role-badge {{ auth()->user()->role }}">{{ auth()->user()->role }}</span>
        </div>
        <form class="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-ghost btn-sm">Keluar</button>
        </form>
        @endauth
    </div>
</nav>

@auth
<div class="mobile-nav" id="mobile-nav">
    @if(auth()->user()->isTeknisi())
    <a href="{{ route('teknisi.dashboard') }}" class="{{ request()->routeIs('teknisi.*') && !request()->routeIs('admin.*') ? 'active' : '' }}">🔧 Dashboard</a>
    <a href="{{ route('admin.users.index') }}" class="yellow {{ request()->routeIs('admin.*') ? 'active' : '' }}">👥 Manajemen User</a>
    @else
    <a href="{{ route('layanan.dashboard') }}" class="{{ request()->routeIs('layanan.*') ? 'active' : '' }}">📋 Dashboard Layanan</a>
    @endif
    <div class="mobile-nav-sep"></div>
    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
        @csrf
        <button type="submit" style="width:100%;text-align:left;background:none;border:none;color:var(--accent2);cursor:pointer;padding:0.7rem 0.75rem;font-size:0.9rem;font-family:inherit;">🚪 Keluar</button>
    </form>
</div>
@endauth

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">❌ {{ session('error') }}</div>
    @endif

    @yield('content')
</div>

@stack('scripts')
<script>
function toggleMobileNav() {
    var nav = document.getElementById('mobile-nav');
    var btn = document.getElementById('hamburger');
    if (nav) nav.classList.toggle('open');
    if (btn) btn.classList.toggle('open');
}
</script>
</body>
</html>
