<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') · Vitrine</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f1115;
            --bg-2: #151821;
            --panel: #1a1d26;
            --panel-2: #202532;
            --ink: #f3f5f9;
            --muted: #8b93a7;
            --line: rgba(255,255,255,.08);
            --accent: #4f8cff;
            --accent-2: #22c55e;
            --warn: #f59e0b;
            --danger: #ef4444;
            --pink: #ec4899;
            --sidebar: #12151c;
            --shadow: 0 12px 40px rgba(0,0,0,.28);
            --radius: 16px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            color: var(--ink);
            background:
                radial-gradient(900px 420px at 80% -10%, rgba(79,140,255,.16), transparent 55%),
                radial-gradient(700px 380px at 0% 100%, rgba(236,72,153,.08), transparent 50%),
                var(--bg);
            font: 14px/1.45 Inter, system-ui, sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        input, select, textarea {
            color: var(--ink);
            background: #12151c;
            caret-color: var(--ink);
        }
        input::placeholder, textarea::placeholder { color: #7b8498; opacity: 1; }
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-text-fill-color: var(--ink);
            -webkit-box-shadow: 0 0 0 1000px #12151c inset;
            transition: background-color 9999s ease-in-out 0s;
        }
        .admin {
            display: grid;
            grid-template-columns: 268px 1fr;
            min-height: 100vh;
        }
        .sidebar {
            background: linear-gradient(180deg, #161a23, var(--sidebar));
            border-right: 1px solid var(--line);
            padding: 1rem .85rem 1.25rem;
            display: flex;
            flex-direction: column;
            gap: .85rem;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow: auto;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .55rem .65rem 1rem;
            border-bottom: 1px solid var(--line);
        }
        .brand-mark {
            width: 38px; height: 38px; border-radius: 12px;
            display: grid; place-items: center;
            background: linear-gradient(135deg, #4f8cff, #7c5cff);
            box-shadow: 0 8px 20px rgba(79,140,255,.35);
            font-weight: 800;
        }
        .brand strong { display: block; font-size: .95rem; letter-spacing: .02em; }
        .brand span { color: var(--muted); font-size: .75rem; }
        .nav-group { display: grid; gap: .18rem; }
        .nav-label {
            padding: .85rem .7rem .3rem;
            color: #6f778b;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
        }
        .nav-link {
            display: flex; align-items: center; gap: .7rem;
            padding: .72rem .8rem;
            border-radius: 12px;
            color: #c7cedd;
            transition: background .15s ease, color .15s ease;
        }
        .nav-link svg { width: 18px; height: 18px; opacity: .85; flex: 0 0 auto; }
        .nav-link:hover { background: rgba(255,255,255,.05); color: #fff; }
        .nav-link.is-active {
            background: linear-gradient(90deg, rgba(79,140,255,.22), rgba(79,140,255,.08));
            color: #fff;
            box-shadow: inset 0 0 0 1px rgba(79,140,255,.25);
        }
        .sidebar-foot {
            margin-top: auto;
            padding: .85rem;
            border-radius: 14px;
            background: rgba(255,255,255,.03);
            border: 1px solid var(--line);
            color: var(--muted);
            font-size: .78rem;
        }
        .main { min-width: 0; display: flex; flex-direction: column; }
        .topbar {
            display: flex; align-items: center; justify-content: space-between; gap: 1rem;
            padding: .9rem 1.35rem;
            background: rgba(18,21,28,.72);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(14px);
            position: sticky; top: 0; z-index: 20;
        }
        .search {
            display: flex; align-items: center; gap: .55rem;
            min-width: min(420px, 42vw);
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: .65rem 1rem;
            color: var(--muted);
        }
        .search input {
            width: 100%; border: 0; outline: 0; background: transparent; color: var(--ink);
        }
        .topbar-actions { display: flex; align-items: center; gap: .65rem; }
        .icon-btn {
            position: relative;
            width: 40px; height: 40px; border-radius: 12px;
            display: grid; place-items: center;
            background: var(--panel);
            border: 1px solid var(--line);
            color: #d7deec;
        }
        .icon-btn .dot {
            position: absolute; top: -4px; right: -4px;
            min-width: 18px; height: 18px; padding: 0 5px;
            border-radius: 999px; background: var(--danger);
            color: #fff; font-size: .68rem; font-weight: 700;
            display: grid; place-items: center;
        }
        .user-chip {
            display: flex; align-items: center; gap: .7rem;
            padding: .35rem .7rem .35rem .35rem;
            border-radius: 999px;
            background: var(--panel);
            border: 1px solid var(--line);
        }
        .avatar {
            width: 34px; height: 34px; border-radius: 50%;
            display: grid; place-items: center;
            background: linear-gradient(135deg, #22c55e, #4f8cff);
            font-weight: 800; font-size: .8rem;
        }
        .user-chip strong { display: block; font-size: .82rem; }
        .user-chip span { color: var(--muted); font-size: .72rem; }
        .content { padding: 1.2rem 1.35rem 2rem; }
        .page-head { margin-bottom: 1rem; }
        .page-head h1 { margin: 0; font-size: 1.35rem; letter-spacing: -.02em; }
        .page-head p { margin: .28rem 0 0; color: var(--muted); }
        .card {
            background: linear-gradient(180deg, rgba(255,255,255,.03), transparent 40%), var(--panel);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 1.05rem 1.1rem;
            box-shadow: var(--shadow);
        }
        .card-title {
            display: flex; justify-content: space-between; align-items: center;
            gap: .8rem; margin-bottom: .9rem;
        }
        .card-title h2 { margin: 0; font-size: .98rem; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .4rem;
            border: 0; border-radius: 999px; padding: .65rem 1rem;
            background: linear-gradient(135deg, #4f8cff, #6d5cff);
            color: #fff; font-weight: 650; cursor: pointer;
            box-shadow: 0 8px 18px rgba(79,140,255,.28);
        }
        .btn-ghost, .btn-danger {
            background: transparent;
            border: 1px solid var(--line);
            box-shadow: none;
            color: var(--ink);
        }
        .btn-danger { color: #ff8f8f; border-color: rgba(239,68,68,.35); }
        .btn-sm { padding: .42rem .72rem; font-size: .8rem; }
        .flash {
            margin-bottom: 1rem; padding: .85rem 1rem; border-radius: 12px;
            background: rgba(34,197,94,.12); color: #86efac;
            border: 1px solid rgba(34,197,94,.25);
        }
        .stats { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: .9rem; }
        .stat {
            position: relative; overflow: hidden;
            padding: 1rem 1.05rem; border-radius: 16px;
            background: var(--panel); border: 1px solid var(--line);
            box-shadow: var(--shadow);
        }
        .stat::after {
            content: ''; position: absolute; inset: auto -20% -40% auto;
            width: 120px; height: 120px; border-radius: 50%;
            background: radial-gradient(circle, rgba(79,140,255,.2), transparent 70%);
        }
        .stat .label { color: var(--muted); font-size: .78rem; margin-bottom: .35rem; }
        .stat strong { display: block; font-size: 1.7rem; line-height: 1; margin-bottom: .45rem; }
        .stat .delta { font-size: .75rem; font-weight: 700; }
        .delta-up { color: #4ade80; }
        .delta-down { color: #fb7185; }
        .spark {
            width: 100%; height: 34px; display: block; margin-top: .2rem;
        }
        .dash-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: .9rem;
            margin: .9rem 0;
        }
        .chart-wrap { height: 240px; }
        .bars {
            display: grid; grid-template-columns: repeat(6, 1fr);
            align-items: end; gap: .55rem; height: 180px; padding-top: .5rem;
        }
        .bar {
            border-radius: 10px 10px 4px 4px;
            background: linear-gradient(180deg, #fb923c, #ec4899);
            min-height: 18%;
            position: relative;
        }
        .bar span {
            position: absolute; left: 50%; bottom: -1.4rem; transform: translateX(-50%);
            color: var(--muted); font-size: .72rem;
        }
        .donut-wrap {
            display: grid; grid-template-columns: 150px 1fr;
            gap: 1rem; align-items: center; min-height: 180px;
        }
        .donut {
            width: 140px; height: 140px; border-radius: 50%;
            background: conic-gradient(#22c55e 0 34%, #4f8cff 34% 68%, #ef4444 68% 100%);
            mask: radial-gradient(circle 42px, transparent 98%, #000 100%);
            -webkit-mask: radial-gradient(circle 42px, transparent 98%, #000 100%);
            margin: 0 auto;
        }
        .legend { display: grid; gap: .55rem; }
        .legend-item { display: flex; justify-content: space-between; gap: .5rem; color: var(--muted); }
        .swatch { width: 10px; height: 10px; border-radius: 50%; display: inline-block; margin-right: .4rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td {
            text-align: left; padding: .8rem .55rem;
            border-bottom: 1px solid var(--line); vertical-align: middle;
        }
        th {
            color: var(--muted); font-size: .72rem; text-transform: uppercase;
            letter-spacing: .05em; font-weight: 700;
        }
        tr:hover td { background: rgba(255,255,255,.02); }
        .thumb {
            width: 42px; height: 42px; object-fit: contain; border-radius: 10px;
            background: #0f1218; border: 1px solid var(--line);
        }
        .badge {
            display: inline-flex; padding: .22rem .55rem; border-radius: 999px;
            background: rgba(255,255,255,.06); color: #c9d2e3; font-size: .72rem; font-weight: 700;
        }
        .badge-ok { background: rgba(34,197,94,.14); color: #86efac; }
        .badge-off { background: rgba(239,68,68,.14); color: #fca5a5; }
        .toolbar { display: flex; gap: .7rem; flex-wrap: wrap; margin-bottom: 1rem; }
        .toolbar form { display: flex; gap: .6rem; flex-wrap: wrap; flex: 1; }
        .toolbar input, .toolbar select,
        .field input, .field select, .field textarea,
        .color-card input[type="text"],
        .color-row input {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: .72rem .85rem;
            background: #0f1218 !important;
            color: #f3f5f9 !important;
        }
        .toolbar input, .toolbar select { width: auto; min-width: 180px; }
        .color-card strong { color: #f3f5f9; }
        .color-card .help { color: #8b93a7; }
        .field { display: grid; gap: .35rem; margin-bottom: 1rem; }
        .field label { font-weight: 650; font-size: .86rem; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .help { color: var(--muted); font-size: .8rem; }
        .color-grid { display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap: 1rem; }
        .color-card {
            border: 1px solid var(--line); border-radius: 14px; padding: .9rem;
            background: #12151c; display: grid; gap: .55rem;
        }
        .color-card input[type="color"] {
            width: 100%; height: 56px; border: 0; background: transparent; padding: 0; cursor: pointer;
        }
        .actions { display: flex; gap: .4rem; flex-wrap: wrap; }
        .empty { padding: 2rem; text-align: center; color: var(--muted); }
        .footer-note {
            margin-top: 1.2rem; text-align: center; color: #667088; font-size: .75rem;
        }
        @media (max-width: 1100px) {
            .dash-grid, .stats { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 980px) {
            .admin { grid-template-columns: 1fr; }
            .sidebar { position: relative; height: auto; }
            .search { min-width: 0; flex: 1; }
            .color-grid, .grid-2 { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 640px) {
            .stats, .dash-grid, .color-grid, .grid-2, .donut-wrap { grid-template-columns: 1fr; }
            .user-meta { display: none; }
            .content, .topbar { padding-left: 1rem; padding-right: 1rem; }
        }
    </style>
</head>
<body>
@php
    $initials = collect(explode(' ', auth()->user()->name ?? 'Admin'))
        ->filter()
        ->take(2)
        ->map(fn ($p) => strtoupper(substr($p, 0, 1)))
        ->implode('');
@endphp
<div class="admin">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">V</div>
            <div>
                <strong>Vitrine</strong>
                <span>Admin console</span>
            </div>
        </div>

        <div class="nav-group">
            <div class="nav-label">Dashboard</div>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 13h7V4H4v9Zm9 7h7V4h-7v16ZM4 20h7v-5H4v5Z"/></svg>
                Overview
            </a>
        </div>

        <div class="nav-group">
            <div class="nav-label">Catalog</div>
            <a class="nav-link {{ request()->routeIs('admin.products.index') || request()->routeIs('admin.products.edit') ? 'is-active' : '' }}" href="{{ route('admin.products.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
                Products
            </a>
            <a class="nav-link {{ request()->routeIs('admin.products.create') ? 'is-active' : '' }}" href="{{ route('admin.products.create') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14M5 12h14"/></svg>
                Add product
            </a>
        </div>

        <div class="nav-group">
            <div class="nav-label">Storefront</div>
            <a class="nav-link {{ request()->routeIs('admin.theme.*') ? 'is-active' : '' }}" href="{{ route('admin.theme.edit') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="M12 3v2M12 19v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M3 12h2M19 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                Theme colors
            </a>
            <a class="nav-link" href="{{ url('/api/vitrine') }}" target="_blank" rel="noreferrer">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16v10H4V7Zm4 10v3m8-3v3M8 7V4m8 3V4"/></svg>
                API · Vitrine
            </a>
        </div>

        <div class="sidebar-foot">
            Manage the virtual room, catalog, and theme tokens from one place.
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <form class="search" action="{{ route('admin.products.index') }}" method="GET">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search products, categories…">
            </form>

            <div class="topbar-actions">
                <a class="icon-btn" href="{{ route('admin.theme.edit') }}" title="Theme">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2"/></svg>
                </a>
                <div class="icon-btn" title="Notifications">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 9a6 6 0 1 1 12 0c0 7 3 7 3 7H3s3 0 3-7Zm6 11a2 2 0 0 0 2-2h-4a2 2 0 0 0 2 2Z"/></svg>
                    <span class="dot">{{ $vitrineCount ?? 0 }}</span>
                </div>
                <div class="user-chip">
                    <div class="avatar">{{ $initials ?: 'A' }}</div>
                    <div class="user-meta">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ auth()->user()->email }}</span>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-ghost btn-sm" type="submit">Log out</button>
                </form>
            </div>
        </header>

        <main class="content">
            <div class="page-head">
                <h1>@yield('heading', 'Dashboard')</h1>
                <p>@yield('subheading', 'Manage products and Vitrine theme')</p>
            </div>

            @if (session('status'))
                <div class="flash">{{ session('status') }}</div>
            @endif

            @yield('content')

            <div class="footer-note">Copyright © {{ date('Y') }} Vitrine. All rights reserved.</div>
        </main>
    </div>
</div>
</body>
</html>
