<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? "KBGC C'19" }}</title>
    <style>
        :root {
            --black: #0d0d0f;
            --panel: #17171a;
            --panel-soft: #202024;
            --gold: #f7c64a;
            --gold-dark: #b98016;
            --red: #d41f2f;
            --text: #fff7df;
            --muted: #c7bda6;
            --line: rgba(247, 198, 74, .22);
            --blue: #2f80ed;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 15% 0%, rgba(247, 198, 74, .18), transparent 28%),
                radial-gradient(circle at 88% 12%, rgba(212, 31, 47, .16), transparent 26%),
                linear-gradient(135deg, #070708 0%, #151518 55%, #080809 100%);
            min-height: 100vh;
        }
        a { color: inherit; text-decoration: none; }
        .app { width: min(1180px, calc(100% - 32px)); margin: 0 auto; padding: 18px 0 34px; }
        .nav {
            position: sticky; top: 0; z-index: 3;
            display: flex; align-items: center; justify-content: space-between; gap: 14px;
            padding: 12px 0 18px; backdrop-filter: blur(14px);
        }
        .brand { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .emblem {
            width: 58px; height: 58px; border-radius: 50%;
            display: grid; place-items: center;
            background: radial-gradient(circle, #242014 0 42%, #090909 43% 100%);
            border: 2px solid var(--gold);
            box-shadow: 0 0 22px rgba(247, 198, 74, .25);
            color: var(--red); font-weight: 900; text-shadow: 0 1px 0 #fff, 0 0 12px rgba(212,31,47,.4);
        }
        .brand-title { font-size: 20px; font-weight: 900; color: var(--gold); letter-spacing: .5px; }
        .brand-sub { font-size: 12px; color: var(--muted); }
        .navlinks { display: flex; gap: 8px; flex-wrap: wrap; justify-content: flex-end; }
        .navlinks a {
            padding: 10px 13px; border: 1px solid var(--line); border-radius: 8px;
            background: rgba(255,255,255,.035); color: var(--text); font-weight: 700; font-size: 14px;
        }
        .navlinks a.active, .navlinks a:hover { background: linear-gradient(135deg, var(--gold), var(--gold-dark)); color: #14110a; }
        .hero {
            display: grid; grid-template-columns: 1.1fr .9fr; gap: 22px; align-items: stretch;
            margin-top: 8px;
        }
        .hero-copy, .panel, .stat, .pay-card {
            border: 1px solid var(--line);
            background: linear-gradient(180deg, rgba(255,255,255,.065), rgba(255,255,255,.025));
            border-radius: 8px;
            box-shadow: 0 18px 44px rgba(0,0,0,.28);
        }
        .hero-copy { padding: 28px; position: relative; overflow: hidden; }
        .hero-copy:before, .hero-copy:after {
            content: ""; position: absolute; width: 170px; height: 70px; top: 30px;
            border-top: 16px solid rgba(247,198,74,.75); border-radius: 90% 90% 0 0;
            filter: drop-shadow(0 8px 10px rgba(0,0,0,.35));
        }
        .hero-copy:before { right: 58%; transform: rotate(-28deg); }
        .hero-copy:after { left: 58%; transform: rotate(28deg); }
        .eyebrow { color: var(--gold); font-weight: 900; text-transform: uppercase; font-size: 13px; }
        h1 { font-size: clamp(34px, 6vw, 64px); line-height: .94; margin: 12px 0 12px; letter-spacing: 0; }
        .red { color: var(--red); text-shadow: 0 2px 0 #fff, 0 0 20px rgba(212,31,47,.35); }
        .lead { color: var(--muted); font-size: 16px; line-height: 1.7; max-width: 620px; }
        .hero-badge {
            min-height: 330px; display: grid; place-items: center; padding: 24px;
            background: linear-gradient(160deg, rgba(247,198,74,.13), rgba(212,31,47,.08)), #111113;
            border: 1px solid var(--line); border-radius: 8px;
        }
        .crest {
            width: min(300px, 80vw); aspect-ratio: 1; border-radius: 50%; display: grid; place-items: center; text-align: center;
            background: radial-gradient(circle, #151515 0 45%, #22190a 46% 52%, #0b0b0c 53% 100%);
            border: 4px solid var(--gold);
            box-shadow: inset 0 0 34px rgba(247,198,74,.14), 0 0 34px rgba(247,198,74,.18);
            position: relative;
        }
        .crest:before, .crest:after {
            content: ""; position: absolute; width: 115px; height: 190px; top: 50px;
            background: linear-gradient(135deg, var(--gold), #7f4d0c);
            clip-path: polygon(0 0, 100% 18%, 70% 38%, 100% 54%, 62% 70%, 88% 100%, 0 78%);
            opacity: .9;
        }
        .crest:before { right: 80%; transform: rotate(-8deg); }
        .crest:after { left: 80%; transform: scaleX(-1) rotate(-8deg); }
        .crest strong { display: block; color: var(--gold); font-size: 34px; line-height: 1.1; }
        .crest span { display: block; font-size: 56px; color: var(--red); font-weight: 900; text-shadow: 0 2px 0 #fff; }
        .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-top: 16px; }
        .stat { padding: 17px; }
        .label { color: var(--muted); font-size: 13px; }
        .value { font-size: 30px; font-weight: 900; margin-top: 7px; color: var(--gold); }
        .panel { padding: 20px; margin-top: 16px; }
        .panel-head { display: flex; align-items: center; justify-content: space-between; gap: 14px; margin-bottom: 16px; }
        h2 { margin: 0; font-size: 21px; }
        .charts { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .bar-row { display: grid; gap: 8px; margin: 13px 0; }
        .bar-line { height: 12px; background: #2c2c31; border-radius: 999px; overflow: hidden; }
        .bar-fill { height: 100%; border-radius: inherit; background: linear-gradient(90deg, var(--gold), #fff0a0); }
        .bar-fill.blue { background: linear-gradient(90deg, var(--blue), #85b9ff); }
        .bar-fill.red { background: linear-gradient(90deg, var(--red), #ff818b); }
        .bar-fill.gray { background: linear-gradient(90deg, #7b8495, #c7ceda); }
        .donut {
            width: 210px; aspect-ratio: 1; border-radius: 50%; margin: 12px auto;
            background: conic-gradient(var(--gold) 0 45%, var(--red) 45% 72%, #757575 72% 100%);
            display: grid; place-items: center;
        }
        .donut:after { content: "C19"; display: grid; place-items: center; width: 118px; aspect-ratio: 1; border-radius: 50%; background: var(--panel); color: var(--gold); font-size: 30px; font-weight: 900; }
        .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 42px; padding: 11px 14px; border-radius: 8px; border: 1px solid var(--line); background: linear-gradient(135deg, var(--gold), var(--gold-dark)); color: #151008; font-weight: 900; }
        .btn.ghost { background: transparent; color: var(--gold); }
        .logout-inline { margin: 0; }
        .logout-inline button { min-height: 34px; border: 1px solid var(--line); border-radius: 8px; background: transparent; color: var(--gold); font: inherit; font-weight: 800; cursor: pointer; padding: 8px 10px; }
        .pay-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
        .pay-card { padding: 18px; position: relative; overflow: hidden; }
        .bank-line { height: 5px; border-radius: 999px; margin-bottom: 14px; }
        .va { font-size: 24px; color: var(--gold); font-weight: 900; letter-spacing: 1px; margin: 13px 0; word-break: break-word; }
        .steps { color: var(--muted); line-height: 1.8; padding-left: 19px; }
        .barcode-wrap { display: grid; grid-template-columns: .85fr 1.15fr; gap: 18px; align-items: center; }
        .barcode-box { background: #fff; color: #111; border-radius: 8px; padding: 20px; text-align: center; }
        .bars { height: 120px; display: flex; justify-content: center; gap: 4px; align-items: stretch; margin: 12px 0; }
        .bars span { background: #111; width: var(--w); }
        .qr { width: 220px; aspect-ratio: 1; margin: 0 auto; background: #fff; display: grid; grid-template-columns: repeat(9, 1fr); gap: 5px; padding: 12px; border-radius: 8px; }
        .qr i { background: #111; border-radius: 2px; }
        .qr i:nth-child(3n), .qr i:nth-child(5n), .qr i:nth-child(7n) { background: #fff; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid var(--line); padding: 12px 8px; text-align: left; }
        th { color: var(--muted); font-size: 13px; }
        @media (max-width: 880px) {
            .hero, .charts, .barcode-wrap, .pay-grid, .grid { grid-template-columns: 1fr; }
            .nav { align-items: flex-start; flex-direction: column; }
            .navlinks { justify-content: flex-start; }
            .crest:before, .crest:after, .hero-copy:before, .hero-copy:after { display: none; }
            table { display: block; overflow-x: auto; white-space: nowrap; }
        }
    </style>
</head>
<body>
<div class="app">
    <header class="nav">
        <a class="brand" href="{{ route('user.dashboard') }}">
            <div class="emblem">C19</div>
            <div>
                <div class="brand-title">KBGC C'19</div>
                <div class="brand-sub">Gajah Mada Arta Basawa</div>
            </div>
        </a>
        <nav class="navlinks">
            <a class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">Dashboard</a>
            <a class="{{ request()->routeIs('user.pembayaran') ? 'active' : '' }}" href="{{ route('user.pembayaran') }}">Pembayaran</a>
            <a class="{{ request()->routeIs('user.barcode') ? 'active' : '' }}" href="{{ route('user.barcode') }}">Barcode</a>
            @if (auth()->user()?->isAdmin())
                <a href="{{ route('dashboard') }}">Admin</a>
            @endif
            <form class="logout-inline" method="post" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
    </header>
    @yield('content')
</div>
</body>
</html>
