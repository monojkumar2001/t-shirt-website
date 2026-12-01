<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') · Vitrine</title>
    <style>
        :root {
            --bg: #f3efe8;
            --panel: #ffffff;
            --ink: #1b1916;
            --muted: #6f675e;
            --line: #e4ddd2;
            --accent: #26342d;
            --accent-soft: #e8efeb;
            --danger: #9b2c2c;
            --sidebar: #1f2a25;
            --sidebar-text: #d9e2dc;
            --sidebar-muted: #9aada3;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            color: var(--ink);
            background: var(--bg);
            font: 14px/1.45 "Segoe UI", system-ui, sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        .admin {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: 100vh;
        }
        .sidebar {
            background: linear-gradient(180deg, #24332c, var(--sidebar));
            color: var(--sidebar-text);
            padding: 1.1rem 0.9rem 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: .7rem;
            padding: .55rem .7rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .brand-mark {
            width: 34px; height: 34px; border-radius: 10px;
            background: #efe5cf; color: #26342d;
            display: grid; place-items: center; font-weight: 800;
        }
        .brand strong { display: block; letter-spacing: .04em; text-transform: uppercase; font-size: .82rem; }
        .brand span { color: var(--sidebar-muted); font-size: .78rem; }
        .nav-group { display: grid; gap: .2rem; }
        .nav-label {
            padding: .75rem .7rem .35rem;
            color: var(--sidebar-muted);
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .08em;
        }
        .nav-link {
            display: flex; align-items: center; gap: .65rem;
            padding: .7rem .75rem; border-radius: 10px;
            color: var(--sidebar-text);
        }
        .nav-link:hover, .nav-link.is-active { background: rgba(255,255,255,.08); }
        .nav-link.is-active { font-weight: 650; }
        .main { display: flex; flex-direction: column; min-width: 0; }
        .topbar {
            display: flex; justify-content: space-between; align-items: center;
            gap: 1rem; padding: 1rem 1.4rem;
            background: color-mix(in srgb, var(--panel) 90%, transparent);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(8px);
            position: sticky; top: 0; z-index: 5;
        }
        .topbar h1 { margin: 0; font-size: 1.15rem; }
        .topbar p { margin: .15rem 0 0; color: var(--muted); font-size: .85rem; }
        .topbar-actions { display: flex; gap: .6rem; align-items: center; }
        .content { padding: 1.25rem 1.4rem 2rem; }
        .card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 1.1rem;
            box-shadow: 0 10px 30px rgba(27,25,22,.04);
        }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .4rem;
            border: 0; border-radius: 999px; padding: .65rem 1rem;
            background: var(--accent); color: #f4efe6; font-weight: 650; cursor: pointer;
        }
        .btn-ghost, .btn-danger {
            background: #fff; color: var(--ink); border: 1px solid var(--line);
        }
        .btn-danger { color: var(--danger); }
        .btn-sm { padding: .45rem .75rem; font-size: .82rem; }
        .flash {
            margin-bottom: 1rem; padding: .8rem 1rem; border-radius: 12px;
            background: var(--accent-soft); color: var(--accent); border: 1px solid #cfe0d6;
        }
        .stats { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: .9rem; }
        .stat { padding: 1rem; border-radius: 14px; background: #fff; border: 1px solid var(--line); }
        .stat strong { display: block; font-size: 1.7rem; line-height: 1; margin-bottom: .3rem; }
        .stat span { color: var(--muted); }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: .75rem .55rem; border-bottom: 1px solid var(--line); vertical-align: middle; }
        th { color: var(--muted); font-size: .78rem; text-transform: uppercase; letter-spacing: .04em; font-weight: 650; }
        .thumb {
            width: 42px; height: 42px; object-fit: contain; border-radius: 8px;
            background: #f3efe8; border: 1px solid var(--line);
        }
        .badge {
            display: inline-flex; padding: .2rem .55rem; border-radius: 999px;
            background: #f1ece4; color: var(--muted); font-size: .75rem; font-weight: 650;
        }
        .badge-ok { background: #e5f5ea; color: #1f7a3a; }
        .badge-off { background: #f7e8e8; color: #9b2c2c; }
        .toolbar { display: flex; gap: .7rem; flex-wrap: wrap; margin-bottom: 1rem; }
        .toolbar input, .toolbar select, .field input, .field select, .field textarea {
            width: 100%; border: 1px solid var(--line); border-radius: 10px;
            padding: .7rem .85rem; background: #fff; font: inherit;
        }
        .toolbar form { display: flex; gap: .6rem; flex-wrap: wrap; flex: 1; }
        .field { display: grid; gap: .35rem; margin-bottom: 1rem; }
        .field label { font-weight: 650; font-size: .88rem; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .help { color: var(--muted); font-size: .8rem; }
        .color-grid { display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap: 1rem; }
        .color-card {
            border: 1px solid var(--line); border-radius: 14px; padding: .9rem;
            background: #fff; display: grid; gap: .55rem;
        }
        .color-card input[type="color"] {
            width: 100%; height: 56px; border: 0; background: transparent; padding: 0; cursor: pointer;
        }
        .color-row { display: flex; gap: .55rem; align-items: center; }
        .actions { display: flex; gap: .4rem; flex-wrap: wrap; }
        .empty { padding: 2rem; text-align: center; color: var(--muted); }
        @media (max-width: 980px) {
            .admin { grid-template-columns: 1fr; }
            .sidebar { position: sticky; top: 0; z-index: 6; }
            .stats, .color-grid, .grid-2 { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 640px) {
            .stats, .color-grid, .grid-2 { grid-template-columns: 1fr; }
            .content, .topbar { padding-left: 1rem; padding-right: 1rem; }
        }
    </style>
</head>
<body>
<div class="admin">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">V</div>
            <div>
                <strong>Vitrine</strong>
                <span>Admin panel</span>
            </div>
        </div>

        <div class="nav-group">
            <div class="nav-label">Overview</div>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
        </div>

        <div class="nav-group">
            <div class="nav-label">Catalog</div>
            <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}" href="{{ route('admin.products.index') }}">Products</a>
            <a class="nav-link {{ request()->routeIs('admin.products.create') ? 'is-active' : '' }}" href="{{ route('admin.products.create') }}">Add product</a>
        </div>

        <div class="nav-group">
            <div class="nav-label">Storefront</div>
            <a class="nav-link {{ request()->routeIs('admin.theme.*') ? 'is-active' : '' }}" href="{{ route('admin.theme.edit') }}">Theme colors</a>
            <a class="nav-link" href="{{ url('/api/vitrine') }}" target="_blank" rel="noreferrer">API · Vitrine</a>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div>
                <h1>@yield('heading', 'Dashboard')</h1>
                <p>@yield('subheading', 'Manage products and Vitrine theme')</p>
            </div>
            <div class="topbar-actions">
                <span class="badge">{{ auth()->user()->email }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-ghost btn-sm" type="submit">Log out</button>
                </form>
            </div>
        </header>

        <main class="content">
            @if (session('status'))
                <div class="flash">{{ session('status') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
