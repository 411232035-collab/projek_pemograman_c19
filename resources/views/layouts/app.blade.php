<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard C19' }}</title>
    <style>
        :root {
            --bg: #f6f7fb;
            --panel: #ffffff;
            --text: #172033;
            --muted: #657085;
            --line: #dfe4ee;
            --brand: #176b87;
            --brand-dark: #0f5168;
            --ok: #16845b;
            --warn: #a16207;
            --danger: #b42318;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; background: var(--bg); color: var(--text); }
        a { color: inherit; text-decoration: none; }
        .shell { min-height: 100vh; display: grid; grid-template-columns: 260px 1fr; }
        .sidebar { background: #101828; color: #fff; padding: 22px; }
        .brand { font-size: 22px; font-weight: 700; margin-bottom: 6px; }
        .subtitle { color: #b9c2d0; font-size: 13px; margin-bottom: 28px; }
        .nav { display: grid; gap: 8px; }
        .nav a, .logout-btn { border: 0; width: 100%; text-align: left; display: block; padding: 11px 12px; border-radius: 8px; background: transparent; color: #d7deea; font-size: 15px; cursor: pointer; }
        .nav a.active, .nav a:hover, .logout-btn:hover { background: #1d2939; color: #fff; }
        .main { padding: 26px; }
        .topbar { display: flex; justify-content: space-between; gap: 16px; align-items: center; margin-bottom: 22px; }
        h1 { margin: 0; font-size: 26px; }
        .muted { color: var(--muted); }
        .grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
        .card, .panel { background: var(--panel); border: 1px solid var(--line); border-radius: 8px; }
        .card { padding: 16px; }
        .card .num { font-size: 28px; font-weight: 700; margin-top: 8px; }
        .panel { padding: 18px; margin-top: 16px; }
        .panel-head { display: flex; align-items: center; justify-content: space-between; gap: 14px; margin-bottom: 14px; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .btn { border: 1px solid transparent; border-radius: 8px; padding: 9px 12px; background: var(--brand); color: #fff; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; min-height: 38px; }
        .btn:hover { background: var(--brand-dark); }
        .btn.secondary { background: #fff; color: var(--text); border-color: var(--line); }
        .btn.danger { background: var(--danger); }
        .btn.small { padding: 7px 10px; min-height: 32px; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid var(--line); padding: 11px 9px; text-align: left; vertical-align: top; }
        th { color: var(--muted); font-size: 13px; font-weight: 700; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .field { display: grid; gap: 7px; }
        label { font-weight: 700; font-size: 14px; }
        input, select, textarea { width: 100%; border: 1px solid var(--line); border-radius: 8px; padding: 10px 11px; font: inherit; background: #fff; color: var(--text); }
        textarea { min-height: 96px; resize: vertical; }
        .full { grid-column: 1 / -1; }
        .alert { padding: 11px 12px; border-radius: 8px; margin-bottom: 14px; border: 1px solid var(--line); background: #fff; }
        .alert.success { border-color: #a6d8c5; color: var(--ok); background: #f0fbf6; }
        .alert.error { border-color: #f1b8b3; color: var(--danger); background: #fff5f5; }
        .badge { display: inline-block; padding: 5px 8px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #eef2f7; color: #344054; }
        .badge.ok { background: #e9f8f1; color: var(--ok); }
        .badge.warn { background: #fff7df; color: var(--warn); }
        .badge.danger { background: #fff1f0; color: var(--danger); }
        .login-page { min-height: 100vh; display: grid; place-items: center; padding: 20px; background: #eef3f7; }
        .login-box { width: min(460px, 100%); background: #fff; border: 1px solid var(--line); border-radius: 8px; padding: 26px; }
        .login-box h1 { margin-bottom: 8px; }
        .login-box form { display: grid; gap: 14px; margin-top: 20px; }
        .login-divider { display: flex; align-items: center; gap: 10px; color: var(--muted); font-size: 13px; }
        .login-divider::before, .login-divider::after { content: ""; height: 1px; flex: 1; background: var(--line); }
        .login-hint { background: #f8fafc; border: 1px solid var(--line); border-radius: 8px; padding: 11px 12px; color: var(--muted); font-size: 13px; line-height: 1.6; }
        .text-link { color: var(--brand); font-weight: 700; }
        .pagination { margin-top: 14px; }
        @media (max-width: 900px) {
            .shell { grid-template-columns: 1fr; }
            .sidebar { position: static; }
            .grid, .form-grid { grid-template-columns: 1fr; }
            .topbar, .panel-head { align-items: flex-start; flex-direction: column; }
            table { display: block; overflow-x: auto; white-space: nowrap; }
        }
    </style>
</head>
<body>
@auth
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">C19 Admin</div>
            <div class="subtitle">Sistem anggota, hadir, dan pembayaran</div>
            <nav class="nav">
                <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}" href="{{ route('anggota.index') }}">Anggota</a>
                <a class="{{ request()->routeIs('kehadiran.*') ? 'active' : '' }}" href="{{ route('kehadiran.index') }}">Kehadiran</a>
                <a class="{{ request()->routeIs('pembayaran.*') ? 'active' : '' }}" href="{{ route('pembayaran.index') }}">Pembayaran</a>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-btn" type="submit">Logout</button>
                </form>
            </nav>
        </aside>
        <main class="main">
            <div class="topbar">
                <div>
                    <h1>{{ $heading ?? $title ?? 'Dashboard' }}</h1>
                    <div class="muted">Login sebagai {{ auth()->user()->name }}</div>
                </div>
            </div>
            @include('layouts.flash')
            @yield('content')
        </main>
    </div>
@else
    @yield('content')
@endauth
</body>
</html>
