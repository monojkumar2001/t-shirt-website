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
            --bg: #f3f5f9;
            --bg-2: #eaf0f7;
            --panel: #ffffff;
            --panel-2: #f8fafc;
            --ink: #17233b;
            --muted: #64748b;
            --line: #e0e6ef;
            --accent: #3273f6;
            --accent-2: #22c55e;
            --warn: #f59e0b;
            --danger: #ef4444;
            --pink: #ec4899;
            --sidebar: #ffffff;
            --shadow: 0 10px 30px rgba(23,35,59,.07);
            --radius: 16px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            color: var(--ink);
            background:
                radial-gradient(900px 420px at 80% -10%, rgba(50,115,246,.10), transparent 55%),
                radial-gradient(700px 380px at 0% 100%, rgba(236,72,153,.06), transparent 50%),
                var(--bg);
            font: 14px/1.45 Inter, system-ui, sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        input, select, textarea {
            color: var(--ink);
            background: #ffffff;
            caret-color: var(--ink);
        }
        input::placeholder, textarea::placeholder { color: #9aa7ba; opacity: 1; }
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-text-fill-color: var(--ink);
            -webkit-box-shadow: 0 0 0 1000px #ffffff inset;
            transition: background-color 9999s ease-in-out 0s;
        }
        .admin {
            display: grid;
            grid-template-columns: 268px 1fr;
            min-height: 100vh;
        }
        .sidebar {
            background: linear-gradient(180deg, #341268 0%, #2a0a54 55%, #1e0740 100%);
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
            background: linear-gradient(135deg, #8b5cf6, #6366f1);
            box-shadow: 0 8px 20px rgba(139,92,246,.45);
            font-weight: 800; color: #ffffff;
        }
        .brand { border-bottom-color: rgba(255,255,255,.14); }
        .brand strong { display: block; font-size: .95rem; letter-spacing: .02em; color: #ffffff; }
        .brand span { color: #c4b5fd; font-size: .75rem; }
        .nav-group { display: grid; gap: .18rem; }
        .nav-label {
            padding: .85rem .7rem .3rem;
            color: #a78bfa;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
        }
        .nav-link {
            display: flex; align-items: center; gap: .7rem;
            padding: .72rem .8rem;
            border-radius: 12px;
            color: #ddd6fe;
            transition: background .15s ease, color .15s ease;
        }
        .nav-link svg { width: 18px; height: 18px; opacity: .85; flex: 0 0 auto; }
        .nav-link:hover { background: rgba(255,255,255,.09); color: #ffffff; }
        .nav-link.is-active {
            background: linear-gradient(90deg, rgba(167,139,250,.42), rgba(167,139,250,.18));
            color: #ffffff;
            font-weight: 650;
            box-shadow: inset 0 0 0 1px rgba(255,255,255,.20);
        }
        .nav-toggle {
            width: 100%; background: transparent; border: 0;
            font: inherit; text-align: left; cursor: pointer;
        }
        .nav-toggle .nav-chevron {
            margin-left: auto; width: 14px; height: 14px;
            transition: transform .18s ease;
        }
        .nav-toggle[aria-expanded="true"] .nav-chevron { transform: rotate(180deg); }
        .nav-submenu {
            display: grid; gap: .18rem;
            margin: .15rem 0 .15rem 1.1rem; padding-left: .55rem;
            border-left: 1px solid rgba(255,255,255,.18);
        }
        .nav-submenu[hidden] { display: none; }
        .nav-sub-link { padding: .58rem .7rem; }
        .sidebar-foot {
            margin-top: auto;
            padding: .85rem;
            border-radius: 14px;
            background: rgba(255,255,255,.08);
            border-color: rgba(255,255,255,.14);
            color: #ddd6fe;
            border: 1px solid var(--line);
            color: var(--muted);
            font-size: .78rem;
        }
        .main { min-width: 0; display: flex; flex-direction: column; }
        .topbar {
            display: flex; align-items: center; justify-content: space-between; gap: 1rem;
            padding: .9rem 1.35rem;
            background: rgba(255,255,255,.86);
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
            color: #475569;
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
            background: linear-gradient(135deg, #22c55e, #3273f6);
            font-weight: 800; font-size: .8rem; color: #ffffff;
        }
        .user-chip strong { display: block; font-size: .82rem; }
        .user-chip span { color: var(--muted); font-size: .72rem; }
        .profile-menu { position: relative; }
        .profile-trigger {
            display: flex; align-items: center; gap: .55rem;
            padding: .22rem .5rem .22rem .22rem;
            border-radius: 999px;
            background: var(--panel);
            border: 1px solid var(--line);
            color: var(--ink);
            cursor: pointer;
            text-align: left;
        }
        .profile-trigger:hover { border-color: #cbd5e1; background: #fbfdff; }
        .profile-trigger .avatar { width: 28px; height: 28px; font-size: .72rem; }
        .profile-trigger .user-meta { line-height: 1.15; }
        .profile-trigger strong { display: block; font-size: .8rem; }
        .profile-trigger .user-meta span { color: var(--muted); font-size: .7rem; }
        .profile-chevron { flex: 0 0 auto; color: var(--muted); transition: transform .2s ease; }
        .profile-trigger[aria-expanded="true"] .profile-chevron { transform: rotate(180deg); }
        .profile-dropdown {
            position: absolute; top: calc(100% + 10px); right: 0; z-index: 60;
            width: min(270px, calc(100vw - 24px));
            padding: .45rem;
            border: 1px solid var(--line); border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 22px 50px rgba(23, 35, 59, .16);
        }
        .profile-dropdown[hidden] { display: none !important; }
        .profile-summary {
            display: flex; align-items: center; gap: .7rem;
            padding: .65rem .7rem .8rem;
            margin-bottom: .35rem;
            border-bottom: 1px solid var(--line);
        }
        .profile-summary strong { display: block; font-size: .88rem; }
        .profile-summary span { display: block; margin-top: .1rem; color: var(--muted); font-size: .74rem; overflow-wrap: anywhere; }
        .profile-item {
            display: flex; align-items: center; gap: .65rem;
            width: 100%; padding: .68rem .7rem;
            border: 0; border-radius: 10px;
            background: transparent; color: var(--ink);
            font: inherit; font-size: .86rem; font-weight: 600;
            text-align: left; cursor: pointer;
        }
        .profile-item svg { flex: 0 0 auto; color: var(--muted); }
        .profile-item:hover { background: #f3f6fb; }
        .profile-item form, .profile-dropdown form { margin: 0; }
        .profile-logout { color: #b91c1c; }
        .profile-logout svg { color: #dc2626; }
        .profile-logout:hover { background: #fef2f2; }
        .content { padding: 1.2rem 1.35rem 2rem; }
        .page-head { margin-bottom: 1rem; display: flex; align-items: flex-start; gap: 1rem; }
        .page-head-text { flex: 1 1 auto; min-width: 0; }
        .page-head h1 { margin: 0; font-size: 1.35rem; letter-spacing: -.02em; }
        .page-head p { margin: .28rem 0 0; color: var(--muted); }
        .card {
            background: linear-gradient(180deg, rgba(50,115,246,.025), transparent 40%), var(--panel);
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
            background: linear-gradient(135deg, #3273f6, #6d5cff);
            color: #fff; font-weight: 650; cursor: pointer;
            box-shadow: 0 8px 18px rgba(50,115,246,.25);
        }
        .btn-ghost, .btn-danger {
            background: transparent;
            border: 1px solid var(--line);
            box-shadow: none;
            color: var(--ink);
        }
        .btn-danger { color: #dc2626; border-color: rgba(239,68,68,.35); }
        .btn-sm { padding: .42rem .72rem; font-size: .8rem; }
        .flash-error {
            margin-bottom: 1rem; padding: .85rem 1rem; border-radius: 12px;
            background: #fef2f2; color: #b91c1c;
            border: 1px solid #fecaca;
        }
        .flash {
            margin-bottom: 1rem; padding: .85rem 1rem; border-radius: 12px;
            background: #f0fdf4; color: #15803d;
            border: 1px solid #bbf7d0;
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
        .delta-up { color: #16a34a; }
        .delta-down { color: #e11d48; }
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
        tr:hover td { background: #f7faff; }
        .thumb {
            width: 42px; height: 42px; object-fit: contain; border-radius: 10px;
            background: #eef2f7; border: 1px solid var(--line);
        }
        .badge {
            display: inline-flex; padding: .22rem .55rem; border-radius: 999px;
            background: #eef2ff; color: #3b4a67; font-size: .72rem; font-weight: 700;
        }
        .badge-ok { background: #dcfce7; color: #15803d; }
        .badge-off { background: #fee2e2; color: #b91c1c; }
        .toolbar { display: flex; gap: .7rem; flex-wrap: wrap; margin-bottom: 1rem; }
        .toolbar form { display: flex; gap: .6rem; flex-wrap: wrap; flex: 1; }
        .toolbar input, .toolbar select,
        .field input, .field select, .field textarea,
        .color-card input[type="text"],
        .color-row input {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 6px;
            padding: .72rem .85rem;
            background: #ffffff !important;
            color: #17233b !important;
        }
        .toolbar input:focus, .toolbar select:focus,
        .field input:focus, .field select:focus, .field textarea:focus,
        .color-card input[type="text"]:focus, .color-row input:focus {
            outline: none;
            border-color: #3273f6;
            box-shadow: 0 0 0 4px rgba(50,115,246,.14);
        }
        .toolbar input, .toolbar select { width: auto; min-width: 180px; }
        .field input:not([type="checkbox"]):not([type="radio"]):not([type="color"]):not([type="file"]),
        .field select,
        .color-row input,
        .color-card input[type="text"],
        .toolbar input,
        .toolbar select { height: 44px; }
        .color-card strong { color: #17233b; }
        .color-card .help { color: #64748b; }
        .field { display: grid; gap: .35rem; margin-bottom: 1rem; }
        .field label { font-weight: 650; font-size: .86rem; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 1rem; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap: 1rem; }
        .help { color: var(--muted); font-size: .8rem; }
        .color-grid { display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap: 1rem; }
        .color-card {
            border: 1px solid var(--line); border-radius: 14px; padding: .9rem;
            background: #f8fafc; display: grid; gap: .55rem;
        }
        .color-card input[type="color"] {
            width: 100%; height: 56px; border: 0; background: transparent; padding: 0; cursor: pointer;
        }
        /* ---- Delivery Charges (design) ---- */
        .delivery-tabs {
            display: grid; grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem; margin-bottom: 1rem;
        }
        .delivery-tab {
            display: flex; align-items: center; gap: .8rem; width: 100%;
            padding: 1rem 1.1rem; border-radius: 12px; text-align: left;
            border: 1.5px solid var(--line); background: #ffffff;
            color: #334155; font-weight: 700; cursor: pointer;
            transition: border-color .15s ease, background .15s ease, color .15s ease, box-shadow .15s ease;
        }
        .delivery-tab:hover { border-color: #cbd5e1; box-shadow: var(--shadow); }
        .delivery-tab-icon {
            flex: 0 0 auto; width: 42px; height: 42px; border-radius: 10px;
            display: grid; place-items: center; background: #eef2f7; color: #64748b;
        }
        .delivery-tab[data-mode="regular"].is-active { background: #faf5ff; border-color: #a855f7; color: #9333ea; box-shadow: 0 0 0 3px rgba(168,85,247,.12); }
        .delivery-tab[data-mode="regular"].is-active .delivery-tab-icon { background: #9333ea; color: #ffffff; }
        .delivery-tab[data-mode="specific"].is-active { background: #eff6ff; border-color: #3b82f6; color: #2563eb; box-shadow: 0 0 0 3px rgba(59,130,246,.12); }
        .delivery-tab[data-mode="specific"].is-active .delivery-tab-icon { background: #2563eb; color: #ffffff; }
        .delivery-tab[data-mode="free"].is-active { background: #ecfdf5; border-color: #10b981; color: #059669; box-shadow: 0 0 0 3px rgba(16,185,129,.12); }
        .delivery-tab[data-mode="free"].is-active .delivery-tab-icon { background: #059669; color: #ffffff; }
        .delivery-panel { padding: 0; overflow: hidden; }
        .delivery-panel[hidden] { display: none !important; }
        .delivery-panel-head {
            display: flex; align-items: center; gap: .85rem;
            padding: 1.05rem 1.35rem; background: #f8fafc; border-bottom: 1px solid var(--line);
        }
        .delivery-panel-head h2 { margin: 0; font-size: 1rem; letter-spacing: -.01em; }
        .delivery-panel-head p { margin: .15rem 0 0; color: var(--muted); font-size: .82rem; }
        .delivery-panel-icon {
            flex: 0 0 auto; width: 42px; height: 42px; border-radius: 10px;
            display: grid; place-items: center; color: #ffffff;
        }
        .delivery-panel-icon.is-regular { background: #9333ea; }
        .delivery-panel-icon.is-specific { background: #2563eb; }
        .delivery-panel-icon.is-free { background: #059669; }
        .delivery-panel-body { padding: 1.35rem; }
        .delivery-panel-body .field { margin-bottom: 1.05rem; }
        .delivery-panel-body textarea { min-height: 110px; resize: vertical; }
        .delivery-actions { display: flex; justify-content: flex-end; margin-top: 1.25rem; }
        .btn-delivery-save {
            border: 0; border-radius: 8px; padding: .82rem 1.55rem;
            background: linear-gradient(90deg, #6d28d9, #8b5cf6);
            color: #ffffff; font-weight: 700; cursor: pointer;
            box-shadow: 0 10px 22px rgba(124, 58, 237, .28);
        }
        .btn-delivery-save:hover { filter: brightness(1.05); }
        .district-row {
            display: grid; grid-template-columns: 1fr 180px 42px;
            gap: .65rem; align-items: center; margin-bottom: .6rem;
        }
        .district-row select, .district-row input {
            width: 100%; height: 44px;
            border: 1px solid var(--line); border-radius: 8px;
            padding: .65rem .8rem; background: #ffffff; color: var(--ink);
        }
        .district-row select:focus, .district-row input:focus {
            outline: none; border-color: #3273f6; box-shadow: 0 0 0 4px rgba(50,115,246,.14);
        }
        .district-remove {
            width: 42px; height: 44px; border: 0; border-radius: 8px;
            background: #fff1f2; color: #e11d48; display: grid; place-items: center;
            cursor: pointer; font-size: 1.05rem; line-height: 1;
        }
        .district-remove:hover { background: #ffe4e6; }
        .add-district {
            border: 1.5px dashed #cbd5e1; background: #ffffff; border-radius: 8px;
            padding: .58rem 1rem; font-weight: 650; color: #334155; cursor: pointer;
        }
        .add-district:hover { border-color: #94a3b8; background: #f8fafc; }
        .free-empty { text-align: center; padding: 1.4rem 1rem 1.6rem; }
        .free-empty-icon {
            width: 72px; height: 72px; border-radius: 50%;
            background: #d1fae5; color: #059669;
            display: grid; place-items: center; margin: 0 auto 1rem;
        }
        .free-empty h3 { margin: 0; font-size: 1rem; }
        .free-empty p { margin: .35rem 0 0; color: var(--muted); font-size: .88rem; }
        .delivery-divider { border: 0; border-top: 1px solid var(--line); margin: 0 0 1.05rem; }
        .delivery-preview-note {
            margin-top: 1rem; padding: .8rem 1rem; border-radius: 10px;
            background: #fffbeb; color: #92400e; border: 1px solid #fde68a; font-size: .85rem;
        }
        .delivery-preview-note[hidden] { display: none !important; }
        /* ---- Inner settings sidebar (second sidebar) ---- */
        .settings-layout {
            display: grid; grid-template-columns: 248px minmax(0, 1fr);
            gap: 1rem; align-items: start;
        }
        .settings-main { min-width: 0; }
        .settings-sidebar {
            background: #ffffff; border: 1px solid var(--line); border-radius: 16px;
            padding: 1rem; box-shadow: var(--shadow);
            position: sticky; top: 92px;
        }
        .settings-sidebar-head {
            display: flex; align-items: center; gap: .75rem;
            padding: .2rem .3rem 1rem; margin-bottom: .7rem;
            border-bottom: 1px solid var(--line);
        }
        .settings-sidebar-icon {
            flex: 0 0 auto; width: 40px; height: 40px; border-radius: 11px;
            display: grid; place-items: center;
            background: linear-gradient(135deg, #7c3aed, #9333ea);
            box-shadow: 0 8px 18px rgba(147, 51, 234, .28);
        }
        /* The generic ".settings-sidebar-head span" rule below used to win
           over the icon's own color, painting the glyph slate-gray on the
           purple tile (nearly invisible). Keep the glyph white. */
        .settings-sidebar-head .settings-sidebar-icon { color: #ffffff; }
        .settings-sidebar-icon svg { display: block; }
        .settings-sidebar-head strong { display: block; font-size: .92rem; letter-spacing: -.01em; }
        .settings-sidebar-head > div span { display: block; color: var(--muted); font-size: .75rem; margin-top: .1rem; }
        .settings-nav { display: grid; gap: .22rem; }
        .settings-nav-label {
            padding: .75rem .65rem .3rem; color: #94a3b8;
            font-size: .68rem; font-weight: 700; letter-spacing: .09em; text-transform: uppercase;
        }
        .settings-nav-label:first-child { padding-top: .1rem; }
        .settings-nav-link {
            display: flex; align-items: center; gap: .65rem;
            padding: .68rem .65rem; border-radius: 10px;
            color: #475569; font-weight: 600;
        }
        .settings-nav-link svg { flex: 0 0 auto; opacity: .85; }
        .settings-nav-link:hover { background: #f8fafc; color: var(--ink); }
        .settings-nav-link.is-active {
            background: #faf5ff; color: #7e22ce;
            box-shadow: inset 0 0 0 1px rgba(168, 85, 247, .28);
        }
        .settings-nav-link .settings-badge {
            margin-left: auto; padding: .16rem .5rem; border-radius: 999px;
            background: #ede9fe; color: #7c3aed; font-size: .65rem; font-weight: 700;
        }
        .settings-subnav {
            display: grid; gap: .18rem;
            margin: .3rem 0 .45rem 1.65rem; padding-left: .65rem;
            border-left: 1px solid var(--line);
        }
        .settings-subnav[hidden] { display: none; }
        a.settings-sub-link { text-decoration: none; }
        .settings-sub-link {
            display: flex; align-items: center; gap: .5rem; width: 100%;
            padding: .52rem .6rem; border: 0; border-radius: 8px;
            background: transparent; color: #64748b;
            font-weight: 600; text-align: left; cursor: pointer;
        }
        .settings-sub-link:hover { background: #f8fafc; color: var(--ink); }
        .settings-sub-link[data-mode="regular"].is-active { background: #faf5ff; color: #9333ea; }
        .settings-sub-link[data-mode="specific"].is-active { background: #eff6ff; color: #2563eb; }
        .settings-sub-link[data-mode="free"].is-active { background: #ecfdf5; color: #059669; }
        .settings-sidebar-note {
            margin-top: 1rem; padding: .85rem; border-radius: 12px;
            background: #f8fafc; border: 1px solid var(--line);
            color: var(--muted); font-size: .78rem;
        }
        .settings-sidebar-note strong { display: block; color: var(--ink); font-size: .82rem; margin-bottom: .25rem; }
        /* Mobile (≤900px): the inner settings sidebar leaves the page flow
           and becomes a left slide-in drawer (same pattern as the main
           admin sidebar), opened by this button at the right of the page
           heading. Hidden on desktop, where the sidebar sits in the grid. */
        .settings-menu-btn {
            display: none;
            align-items: center; gap: .45rem; flex: 0 0 auto;
            height: 40px; padding: 0 .85rem; margin-top: .1rem;
            background: var(--panel); border: 1px solid var(--line); border-radius: 10px;
            color: var(--ink); font: inherit; font-size: .85rem; font-weight: 700;
            cursor: pointer; box-shadow: var(--shadow);
        }
        .settings-menu-btn svg { color: #7c3aed; }
        .settings-menu-btn:hover { background: #faf5ff; border-color: rgba(168, 85, 247, .4); }
        .settings-backdrop {
            display: none;
            position: fixed; inset: 0; z-index: 65;
            background: rgba(15, 23, 42, .38);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
        }
        .settings-sidebar-close {
            display: none;
            width: 36px; height: 36px; border-radius: 10px;
            place-items: center; flex: 0 0 auto; margin-left: auto;
            background: var(--panel); border: 1px solid var(--line); color: #334155;
            cursor: pointer;
        }
        .settings-sidebar-close:hover { background: #f1f5fb; color: #1d4fd7; }
        /* ---- Shop Sitemap URL (inner menu, below Delivery Charges) ---- */
        .settings-sitemap {
            display: grid; gap: .42rem; min-width: 0; max-width: 100%;
            margin: .45rem 0 .15rem; padding: .8rem;
            border: 1px solid var(--line); border-radius: 12px; background: #f8fafc;
        }
        .settings-sitemap label {
            display: flex; align-items: center; gap: .45rem;
            font-weight: 700; font-size: .82rem; color: var(--ink);
        }
        .settings-sitemap label svg { flex: 0 0 auto; color: #059669; }
        .settings-sitemap p { margin: 0; color: var(--muted); font-size: .72rem; }
        .settings-sitemap-row { display: flex; gap: .4rem; min-width: 0; }
        .settings-sitemap-row input {
            flex: 1 1 0; min-width: 0; height: 38px;
            border: 1px solid var(--line); border-radius: 8px;
            padding: .5rem .6rem; background: #ffffff; color: var(--ink);
            font-size: .72rem;
        }
        .settings-sitemap-row input:focus {
            outline: none; border-color: #3273f6; box-shadow: 0 0 0 4px rgba(50,115,246,.14);
        }
        .settings-sitemap-copy {
            flex: 0 0 auto; display: inline-flex; align-items: center; gap: .32rem;
            border: 0; border-radius: 8px; padding: 0 .68rem;
            background: #17233b; color: #ffffff;
            font-size: .72rem; font-weight: 700; cursor: pointer;
        }
        .settings-sitemap-copy:hover { background: #24365c; }
        .settings-sitemap-help { color: var(--muted); font-size: .68rem; }
        .settings-sitemap-copied { color: #15803d; font-size: .7rem; font-weight: 700; }
        .settings-sitemap-copied[hidden] { display: none !important; }
        .settings-sitemap[hidden] { display: none; }
        .settings-nav-toggle {
            width: 100%; background: transparent; border: 0;
            font: inherit; text-align: left; cursor: pointer;
        }
        .settings-nav-toggle .settings-chevron {
            margin-left: auto; transition: transform .18s ease;
        }
        .settings-nav-toggle[aria-expanded="true"] .settings-chevron { transform: rotate(180deg); }
        .settings-sitemap-update { width: 100%; justify-content: center; }
        /* ---- Shop Sitemap (right-side panel) ---- */
        .delivery-tabs[hidden] { display: none !important; }
        .delivery-panel-icon.is-sitemap { background: #059669; }
        .sitemap-url-row { display: flex; gap: .6rem; min-width: 0; }
        .sitemap-url-row input { flex: 1 1 0; min-width: 0; }
        .sitemap-url-row .settings-sitemap-copy { height: 44px; padding: 0 1.1rem; font-size: .85rem; border-radius: 8px; }
        /* ---- AI discovery (llms.txt, right-side panel) ---- */
        .delivery-panel-icon.is-ai { background: #7c3aed; }
        .ai-panel input[readonly] { background: #f8fafc !important; }
        .ai-discovery-note {
            display: flex; align-items: flex-start; gap: .45rem;
            margin: .35rem 0 0; color: var(--muted); font-size: .82rem;
        }
        .ai-discovery-note svg { flex: 0 0 auto; margin-top: .12rem; }
        /* ---- Facebook catalog feed (right-side panel) ---- */
        .delivery-panel-icon.is-facebook { background: #1877f2; }
        .facebook-panel input[readonly] { background: #f8fafc !important; }
        .feed-code {
            padding: .08rem .32rem; border-radius: 5px;
            background: #f1f5f9; border: 1px solid var(--line);
            font-size: .78em;
        }
        /* ---- Google Tag Manager (right-side panel) ---- */
        .delivery-panel-icon.is-gtm { background: #2563eb; }
        .tracking-hint {
            display: flex; align-items: flex-start; gap: .4rem;
            color: var(--muted); font-size: .78rem;
        }
        .tracking-hint svg { flex: 0 0 auto; margin-top: .1rem; }
        /* ---- Telegram Order Alert (right-side panel) ---- */
        .delivery-panel-icon.is-telegram { background: #229ed9; }
        .tg-howto {
            padding: 1rem 1.1rem; border-radius: 12px;
            background: #eff8ff; border: 1px solid #d6eaf8;
            color: #334155; font-size: .88rem; margin-bottom: 1.25rem;
        }
        .tg-howto strong { display: block; color: #17233b; margin-bottom: .45rem; }
        .tg-howto ol { margin: 0; padding-left: 1.15rem; display: grid; gap: .28rem; }
        .tg-bot-head { display: flex; align-items: center; gap: .85rem; margin-bottom: 1rem; }
        .tg-bot-head h3 { margin: 0; font-size: .98rem; }
        .tg-bot-head p { margin: .15rem 0 0; color: var(--muted); font-size: .82rem; }
        .tg-connected {
            display: flex; align-items: flex-start; gap: .6rem;
            padding: .8rem 1rem; border-radius: 12px; margin-bottom: 1.05rem;
            background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d;
        }
        .tg-connected.is-saved { background: #fffbeb; border-color: #fde68a; color: #92400e; }
        .tg-connected svg { flex: 0 0 auto; margin-top: .1rem; }
        .tg-connected strong { display: block; font-size: .88rem; }
        .tg-connected small { display: block; font-size: .78rem; opacity: .85; margin-top: .12rem; }
        .tg-enable-row { display: flex !important; align-items: center; gap: .7rem; }
        .tg-enable-row > label:first-child { margin: 0; }
        .tg-switch { position: relative; display: inline-block; width: 46px; height: 26px; flex: 0 0 auto; }
        .tg-switch input { position: absolute; opacity: 0; width: 0; height: 0; }
        .tg-slider {
            position: absolute; inset: 0; border-radius: 999px;
            background: #cbd5e1; cursor: pointer; transition: background .18s ease;
        }
        .tg-slider::before {
            content: ''; position: absolute; width: 20px; height: 20px;
            left: 3px; top: 3px; border-radius: 50%;
            background: #ffffff; box-shadow: 0 1px 4px rgba(15,23,42,.25);
            transition: transform .18s ease;
        }
        .tg-switch input:checked + .tg-slider { background: #2563eb; }
        .tg-switch input:checked + .tg-slider::before { transform: translateX(20px); }
        .tg-enable-state { font-weight: 650; font-size: .88rem; color: #334155; }
        .tg-actions { display: flex; gap: .7rem; flex-wrap: wrap; margin-top: 1.25rem; }
        .btn-tg-test {
            border: 1.5px solid #3273f6; border-radius: 8px; padding: .82rem 1.35rem;
            background: #ffffff; color: #2563eb;
            font-weight: 700; cursor: pointer;
        }
        .btn-tg-test:hover { background: #eff6ff; }
        /* ---- Shop Information (right-side stack) ---- */
        .shopinfo-stack {
            display: grid; gap: 1rem; align-items: start;
            grid-template-columns: minmax(0, 9fr) minmax(240px, 3fr);
        }
        .shopinfo-stack[hidden] { display: none !important; }
        .shopinfo-main, .shopinfo-side { display: grid; gap: 1rem; min-width: 0; }
        .shopinfo-side { position: static; }
        .shopinfo-side .qr-box img:first-child { width: 100%; max-width: 220px; height: auto; aspect-ratio: 1; }
        .shopinfo-side .qr-url-row, .shopinfo-side .btn-qr-download { max-width: 100%; }
        .shopinfo-side .upload-preview-box { width: 160px; height: 160px; }
        @media (max-width: 1150px) {
            .shopinfo-stack { grid-template-columns: 1fr; }
            .shopinfo-side { position: static; }
        }
        .req { color: #e11d48; }
        .delivery-panel-icon.is-shopinfo { background: #7c3aed; }
        .delivery-panel-icon.is-qr { background: #111827; }
        .delivery-panel-icon.is-shopsettings { background: #0ea5e9; }
        .delivery-panel-icon.is-logo { background: #f59e0b; }
        .delivery-panel-icon.is-seo { background: #059669; }
        .qr-wrap { display: flex; justify-content: center; margin-bottom: 1.1rem; }
        .qr-box {
            position: relative; padding: 14px; border-radius: 16px;
            background: #ffffff; border: 1px solid var(--line);
            box-shadow: 0 14px 34px rgba(15,23,42,.12);
            line-height: 0;
        }
        .qr-box img:first-child { width: 240px; height: 240px; }
        .qr-logo {
            position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%);
            width: 54px; height: 54px; object-fit: contain;
            background: #ffffff; border-radius: 10px; padding: 4px;
            box-shadow: 0 2px 10px rgba(15,23,42,.18);
        }
        .qr-url-row { display: flex; gap: .55rem; max-width: 560px; margin: 0 auto; }
        .qr-url-row input {
            flex: 1 1 0; min-width: 0; height: 46px;
            border: 1px solid var(--line); border-radius: 10px;
            padding: .65rem .85rem; background: #ffffff; color: var(--ink); font-weight: 600;
        }
        .qr-icon-btn {
            flex: 0 0 auto; width: 46px; height: 46px; border: 0; border-radius: 10px;
            background: linear-gradient(135deg, #6d28d9, #9333ea); color: #ffffff;
            display: grid; place-items: center; cursor: pointer; text-decoration: none;
        }
        .qr-icon-btn:hover { filter: brightness(1.07); }
        .btn-qr-download {
            display: flex; align-items: center; justify-content: center; gap: .55rem;
            max-width: 560px; margin: 1rem auto 0; padding: .9rem 1rem;
            border-radius: 10px; text-decoration: none;
            background: linear-gradient(90deg, #4f46e5, #9333ea); color: #ffffff;
            font-weight: 750; box-shadow: 0 10px 22px rgba(124,58,237,.28);
        }
        .btn-qr-download:hover { filter: brightness(1.06); }
        .qr-note { text-align: center; color: var(--muted); font-size: .84rem; margin: .9rem 0 0; }
        .setting-toggle-row {
            display: flex; align-items: center; gap: 1rem;
            padding: 1rem 1.1rem; margin-bottom: 1rem;
            border: 1px solid var(--line); border-radius: 12px; background: #f8fafc;
        }
        .setting-toggle-row > div { flex: 1 1 auto; min-width: 0; }
        .setting-toggle-row strong { display: block; font-size: .92rem; }
        .setting-toggle-row p { margin: .3rem 0 0; color: var(--muted); font-size: .82rem; }
        .toggle-badge {
            flex: 0 0 auto; padding: .3rem .75rem; border-radius: 999px;
            background: #dcfce7; color: #15803d; font-size: .74rem; font-weight: 750;
        }
        .toggle-badge.is-purple { background: #f3e8ff; color: #9333ea; }
        .toggle-badge.is-off { background: #f1f5f9 !important; color: #64748b !important; }
        .tg-switch.is-green input:checked + .tg-slider { background: #16a34a; }
        .tg-switch.is-purple input:checked + .tg-slider { background: #9333ea; }
        .vat-row { position: relative; }
        .vat-row span {
            position: absolute; left: .85rem; top: 50%; transform: translateY(-50%);
            color: var(--muted); font-weight: 650;
        }
        .vat-row input { padding-left: 2rem !important; }
        .upload-preview-box {
            width: 190px; height: 190px; margin: 0 auto 1.1rem;
            border: 1.5px dashed #cbd5e1; border-radius: 14px; background: #f8fafc;
            display: grid; place-items: center; overflow: hidden;
        }
        .upload-preview-box img { max-width: 100%; max-height: 100%; object-fit: contain; }
        .upload-placeholder {
            width: 74px; height: 74px; border-radius: 50%;
            background: #ede9fe; color: #7c3aed;
            display: grid; place-items: center; font-size: 1.7rem; font-weight: 800;
        }
        .upload-placeholder.is-wide { width: auto; height: auto; border-radius: 10px; padding: .7rem 1.1rem; font-size: .88rem; }
        .upload-placeholder.is-favicon { padding: .38rem .75rem; border-radius: 999px; font-size: .72rem; font-weight: 650; letter-spacing: .01em; }
        .upload-actions { display: flex; align-items: center; justify-content: center; gap: .7rem; flex-wrap: wrap; }
        .upload-btn { display: inline-flex !important; align-items: center; gap: .5rem; cursor: pointer; text-decoration: none; }
        .upload-btn.is-sm { padding: .58rem 1rem; font-size: .85rem; }
        .file-name { color: var(--muted); font-size: .8rem; }
        .file-name:empty { display: none; }
        .shopinfo-side .upload-actions { margin-bottom: 1.6rem; }
        .shopinfo-side .delivery-divider { margin-bottom: 1.15rem; }
        .shopinfo-side .delivery-actions { margin-top: .35rem; }
        .upload-drop-box {
            border: 1.5px dashed #cbd5e1; border-radius: 14px; background: #f8fafc;
            padding: 1.2rem; display: grid; justify-items: center; gap: .8rem;
        }
        .upload-drop-box img { max-width: 320px; max-height: 150px; object-fit: contain; }
        .upload-drop-box img.favicon-preview { max-width: 64px; max-height: 64px; }
        .char-count { color: #94a3b8; font-size: .72rem; }
        @media (max-width: 1100px) {
            .settings-layout { grid-template-columns: 220px minmax(0, 1fr); }
        }
        @media (max-width: 900px) {
            .settings-layout { grid-template-columns: minmax(0, 1fr); }
            /* Mobile: no inner sidebar in the page flow. It slides in from
               the left as a drawer — same behaviour as the main sidebar —
               when the "Menu" button beside the page heading is tapped. */
            .settings-menu-btn { display: inline-flex; }
            .settings-sidebar {
                position: fixed; top: 0; left: 0; z-index: 70;
                width: min(300px, 84vw); height: 100dvh;
                padding: 1rem; overflow-y: auto;
                border: 0; border-right: 1px solid var(--line); border-radius: 0;
                transform: translateX(-105%);
                transition: transform .28s ease;
                box-shadow: 24px 0 60px rgba(15, 23, 42, .18);
            }
            body.settings-menu-open .settings-sidebar { transform: translateX(0); }
            body.settings-menu-open { overflow: hidden; }
            body.settings-menu-open .settings-backdrop { display: block; }
            .settings-sidebar-close { display: grid; }
        }
        @media (max-width: 760px) {
            .delivery-tabs { grid-template-columns: 1fr; }
            .district-row { grid-template-columns: 1fr; }
            .district-remove { width: 100%; }
            .delivery-panel-body { padding: 1rem; }
            .delivery-panel-head { padding: 1rem; gap: .7rem; }
            /* Save buttons become full-width thumb-friendly bars. */
            .delivery-actions { justify-content: stretch; }
            .delivery-actions .btn-delivery-save { width: 100%; }
            .tg-actions .btn-delivery-save, .tg-actions .btn-tg-test { flex: 1 1 100%; }
            .setting-toggle-row { flex-wrap: wrap; gap: .7rem; }
            .setting-toggle-row > div { flex: 1 1 100%; }
            .qr-box img:first-child { width: min(240px, 68vw); height: auto; }
            .sitemap-url-row { flex-wrap: wrap; }
            .sitemap-url-row .settings-sitemap-copy { width: 100%; }
        }
        .actions { display: flex; gap: .4rem; flex-wrap: wrap; }
        /* A <td> must stay a table-cell: making it a flex container stops it
           stretching to the full row height, so its bottom border lands
           above the row's border line and the line looks broken (right side
           of every list table). Lay the buttons out inline instead. */
        td.actions { display: table-cell; }
        td.actions > form { display: inline-block; }
        td.actions > * + * { margin-left: .4rem; }
        .empty { padding: 2rem; text-align: center; color: var(--muted); }
        .footer-note {
            margin-top: 1.2rem; text-align: center; color: #94a3b8; font-size: .75rem;
        }
        /* ---- Product form (light, user friendly) ---- */
        .product-form { display: grid; gap: 1rem; width: 100%; }
        .product-form .field { margin-bottom: 0; }
        .form-section { padding: 1.35rem 1.4rem 1.45rem; }
        .section-head { display: flex; align-items: flex-start; gap: .85rem; margin-bottom: 1.15rem; }
        .section-num {
            flex: 0 0 auto; width: 36px; height: 36px; border-radius: 12px;
            display: grid; place-items: center;
            background: linear-gradient(135deg, rgba(50,115,246,.16), rgba(124,92,255,.16));
            color: #2456c8; font-weight: 800; font-size: .9rem;
            border: 1px solid rgba(50,115,246,.22);
        }
        .section-head h2 { margin: 0; font-size: 1.02rem; letter-spacing: -.01em; }
        .section-head p { margin: .18rem 0 0; color: var(--muted); font-size: .82rem; }
        .req { color: #dc2626; font-weight: 800; }
        .field-error { color: #b91c1c; font-size: .8rem; }
        .pill-group { display: flex; flex-wrap: wrap; gap: .5rem; }
        .pill-check {
            display: inline-flex; gap: .45rem; align-items: center; font-weight: 600;
            border: 1px solid var(--line); border-radius: 999px; padding: .5rem .8rem;
            cursor: pointer; background: #ffffff; color: #334155;
            transition: border-color .15s ease, background .15s ease, color .15s ease, box-shadow .15s ease;
        }
        .pill-check:hover { border-color: #b9cdf5; background: #f5f9ff; }
        .pill-check:has(input:checked) {
            background: #eaf2ff; border-color: #3273f6; color: #1d4fd7;
            box-shadow: 0 0 0 3px rgba(50,115,246,.12);
        }
        .pill-check input { accent-color: #3273f6; }
        .pill-dot { width: 14px; height: 14px; border-radius: 50%; border: 1px solid var(--line); display: inline-block; flex: 0 0 auto; }
        .toggle-check {
            display: inline-flex; gap: .55rem; align-items: center; font-weight: 650;
            border: 1px solid var(--line); border-radius: 14px; padding: .75rem 1rem;
            cursor: pointer; background: #ffffff; color: #334155;
            transition: border-color .15s ease, background .15s ease, color .15s ease, box-shadow .15s ease;
        }
        .toggle-check:has(input:checked) {
            background: #eaf2ff; border-color: #3273f6; color: #1d4fd7;
            box-shadow: 0 0 0 3px rgba(50,115,246,.12);
        }
        .toggle-check input { accent-color: #3273f6; width: 17px; height: 17px; }
        .option-panel {
            background: #f8fafc; border: 1px solid var(--line); border-radius: 8px; padding: 1rem 1.05rem 1.05rem;
        }
        .option-head { display: flex; align-items: center; justify-content: space-between; gap: .75rem; margin-bottom: .85rem; }
        .option-head > label { font-weight: 650; font-size: .88rem; }
        .selected-count {
            flex: 0 0 auto; font-size: .72rem; font-weight: 700; color: #64748b;
            background: #eef2f7; border: 1px solid var(--line); border-radius: 999px; padding: .22rem .6rem;
        }
        .selected-count.has-selection { color: #1d4fd7; background: #eaf2ff; border-color: rgba(50,115,246,.3); }
        .option-actions { display: flex; gap: .45rem; margin-top: .85rem; }
        .option-action {
            border: 1px solid var(--line); background: #ffffff; color: #334155;
            border-radius: 6px; padding: .38rem .7rem; font-size: .78rem; font-weight: 650; cursor: pointer;
        }
        .option-action:hover { border-color: #b9cdf5; color: #1d4fd7; background: #f5f9ff; }
        .color-chip, .size-chip { position: relative; cursor: pointer; transition: border-color .15s ease, background .15s ease, color .15s ease, box-shadow .15s ease; }
        .color-chip input, .size-chip input { position: absolute; opacity: 0; pointer-events: none; }
        .color-chip:focus-within, .size-chip:focus-within { box-shadow: 0 0 0 4px rgba(50,115,246,.16); }
        .color-chip {
            display: inline-flex; align-items: center; gap: .5rem;
            background: #ffffff; border: 1px solid var(--line); border-radius: 999px;
            padding: .55rem .85rem .55rem .6rem; font-weight: 600; color: #334155;
        }
        .color-chip:hover { border-color: #b9cdf5; background: #f5f9ff; }
        .color-chip .pill-dot { width: 20px; height: 20px; border: 2px solid rgba(23,35,59,.12); }
        .color-chip .chip-check {
            display: none; width: 18px; height: 18px; border-radius: 50%;
            background: #3273f6; color: #ffffff; font-size: .68rem; font-weight: 800;
            place-items: center; line-height: 1;
        }
        .color-chip:has(input:checked) { background: #eaf2ff; border-color: #3273f6; color: #1d4fd7; box-shadow: 0 0 0 3px rgba(50,115,246,.12); }
        .color-chip:has(input:checked) .chip-check { display: grid; }
        .size-tiles { display: flex; flex-wrap: wrap; gap: .5rem; }
        .size-chip {
            min-width: 54px; height: 44px; padding: 0 .95rem;
            display: inline-flex; align-items: center; justify-content: center;
            background: #ffffff; border: 1px solid var(--line); border-radius: 8px;
            font-weight: 750; color: #334155;
        }
        .size-chip:hover { border-color: #b9cdf5; background: #f5f9ff; color: #1d4fd7; }
        .size-chip:has(input:checked) { background: #3273f6; border-color: #3273f6; color: #ffffff; box-shadow: 0 6px 16px rgba(50,115,246,.25); }
        .upload-wrap { display: grid; grid-template-columns: 128px 1fr; gap: 1rem; align-items: stretch; }
        .upload-preview {
            width: 128px; height: 128px; object-fit: contain;
            background: #f1f5f9; border: 1px solid var(--line); border-radius: 8px;
        }
        .upload-box {
            display: grid; place-items: center; align-content: center; gap: .3rem; text-align: center;
            border: 1.5px dashed #a9c3f5; border-radius: 8px; background: #f7faff;
            padding: 1rem; cursor: pointer; color: #334155;
            transition: border-color .15s ease, background .15s ease;
        }
        .upload-box:hover { border-color: #3273f6; background: #eef5ff; }
        .upload-box strong { font-size: .92rem; color: #1d4fd7; }
        .upload-box span { color: var(--muted); font-size: .78rem; }
        .upload-box .upload-file-name { color: #334155; font-weight: 650; }
        @media (max-width: 640px) { .upload-wrap { grid-template-columns: 1fr; } .upload-preview { width: 100%; } }
        .form-actions-bar {
            position: sticky; bottom: 1rem; z-index: 6;
            display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;
            background: rgba(255,255,255,.95); backdrop-filter: blur(10px);
            border: 1px solid var(--line); border-radius: 16px;
            padding: .9rem 1.05rem; box-shadow: 0 16px 40px rgba(23,35,59,.13);
        }
        .rich-editor {
            border: 1px solid var(--line); border-radius: 6px; background: #ffffff; overflow: hidden;
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        .rich-editor:focus-within { border-color: #3273f6; box-shadow: 0 0 0 4px rgba(50,115,246,.14); }
        .rich-toolbar {
            display: flex; flex-wrap: wrap; gap: .3rem; align-items: center;
            padding: .45rem .55rem; background: #f8fafc; border-bottom: 1px solid var(--line);
        }
        .rich-btn {
            min-width: 32px; height: 32px; padding: 0 .5rem;
            display: inline-grid; place-items: center;
            border: 1px solid transparent; border-radius: 6px; background: transparent;
            color: #334155; font-weight: 700; font-size: .85rem; cursor: pointer;
        }
        .rich-btn:hover { background: #eef2ff; border-color: #dbe4f2; color: #1d4fd7; }
        .rich-sep { width: 1px; height: 20px; background: var(--line); margin: 0 .25rem; }
        .rich-body { min-height: 150px; padding: .8rem .9rem; outline: none; color: var(--ink); }
        .rich-body:empty::before { content: attr(data-placeholder); color: #9aa7ba; pointer-events: none; }
        .rich-body p { margin: 0 0 .6rem; }
        .rich-body ul, .rich-body ol { margin: 0 0 .6rem; padding-left: 1.25rem; }
        .form-actions-bar .bar-text strong { display: block; font-size: .9rem; }
        .form-actions-bar .bar-text span { color: var(--muted); font-size: .78rem; }
        .delete-modal-overlay {
            position: fixed; inset: 0; z-index: 100;
            background: rgba(15, 23, 42, .48);
            display: none; align-items: center; justify-content: center;
            padding: 1rem;
        }
        .delete-modal-overlay.is-open { display: flex; }
        .delete-modal {
            width: min(380px, 100%);
            background: #ffffff; border-radius: 22px;
            padding: 1.6rem 1.5rem 1.4rem;
            box-shadow: 0 24px 60px rgba(15, 23, 42, .28);
            text-align: left;
            animation: delete-modal-in .18s ease-out;
        }
        @keyframes delete-modal-in {
            from { opacity: 0; transform: scale(.96) translateY(6px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .delete-modal h3 { margin: 0; font-size: 1.12rem; font-weight: 750; color: #111827; letter-spacing: -.01em; }
        .delete-modal p { margin: .45rem 0 0; color: #8a94a6; font-size: .92rem; }
        .delete-modal-actions { display: grid; grid-template-columns: 1fr 1fr; gap: .7rem; margin-top: 1.35rem; }
        .delete-modal-btn {
            border: 0; border-radius: 999px; padding: .78rem 1rem;
            background: #f1f2f5; color: #111827;
            font-weight: 650; font-size: .95rem; cursor: pointer;
            transition: background .15s ease;
        }
        .delete-modal-btn:hover { background: #e6e8ee; }
        .delete-modal-btn.is-delete { color: #e5484d; }
        .delete-modal-btn.is-delete:hover { background: #fdecec; }
        /* ---- Success popup (same style as delete modal) ---- */
        .success-modal-overlay {
            position: fixed; inset: 0; z-index: 101;
            background: rgba(15, 23, 42, .48);
            display: none; align-items: center; justify-content: center;
            padding: 1rem;
        }
        .success-modal-overlay.is-open { display: flex; }
        .success-modal {
            width: min(380px, 100%);
            background: #ffffff; border-radius: 22px;
            padding: 1.7rem 1.5rem 1.4rem;
            box-shadow: 0 24px 60px rgba(15, 23, 42, .28);
            text-align: center;
            animation: delete-modal-in .18s ease-out;
        }
        .success-modal-icon {
            width: 58px; height: 58px; border-radius: 50%;
            background: #dcfce7; color: #16a34a;
            display: grid; place-items: center;
            margin: 0 auto 1rem;
        }
        .success-modal h3 { margin: 0; font-size: 1.12rem; font-weight: 750; color: #111827; letter-spacing: -.01em; }
        .success-modal p { margin: .45rem 0 0; color: #8a94a6; font-size: .92rem; }
        .success-modal-btn {
            width: 100%; margin-top: 1.35rem;
            border: 0; border-radius: 999px; padding: .78rem 1rem;
            background: linear-gradient(90deg, #6d28d9, #8b5cf6); color: #ffffff;
            font-weight: 700; font-size: .95rem; cursor: pointer;
            box-shadow: 0 10px 22px rgba(124, 58, 237, .28);
            transition: filter .15s ease;
        }
        .success-modal-btn:hover { filter: brightness(1.06); }
        @media (max-width: 1100px) {
            .dash-grid, .stats { grid-template-columns: 1fr 1fr; }
            .grid-4, .grid-3 { grid-template-columns: repeat(2, minmax(0,1fr)); }
        }
        .menu-toggle, .sidebar-close {
            display: none;
            width: 40px; height: 40px; border-radius: 10px;
            place-items: center; flex: 0 0 auto;
            background: var(--panel); border: 1px solid var(--line); color: #334155;
            cursor: pointer;
        }
        .menu-toggle:hover, .sidebar-close:hover { background: #f1f5fb; color: #1d4fd7; }
        .sidebar-close { margin-left: auto; }
        .sidebar-backdrop {
            display: none;
            position: fixed; inset: 0; z-index: 55;
            background: rgba(15, 23, 42, .38);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
        }
        @media (max-width: 980px) {
            .admin { grid-template-columns: 1fr; }
            .sidebar {
                position: fixed; top: 0; left: 0; z-index: 60;
                width: min(300px, 84vw); height: 100dvh;
                transform: translateX(-105%);
                transition: transform .28s ease;
                box-shadow: 24px 0 60px rgba(15, 23, 42, .18);
            }
            body.sidebar-open .sidebar { transform: translateX(0); }
            body.sidebar-open { overflow: hidden; }
            body.sidebar-open .sidebar-backdrop { display: block; }
            .menu-toggle, .sidebar-close { display: grid; }
            .search { min-width: 0; flex: 1; }
            .color-grid, .grid-2 { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 640px) {
            .stats, .dash-grid, .color-grid, .grid-2, .grid-3, .grid-4, .donut-wrap { grid-template-columns: 1fr; }
            .search { display: none; }
            .topbar-actions { margin-left: auto; }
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
    <div class="sidebar-backdrop" data-sidebar-close aria-hidden="true"></div>
    <aside class="sidebar" id="admin-sidebar">
        <div class="brand">
            <div class="brand-mark">V</div>
            <div>
                <strong>VibesVeste</strong>
                <span>Admin console</span>
            </div>
            <button class="sidebar-close" type="button" data-sidebar-close aria-label="Close menu">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="nav-group">
            <div class="nav-label">Dashboard</div>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 13h7V4H4v9Zm9 7h7V4h-7v16ZM4 20h7v-5H4v5Z"/></svg>
                Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}" href="{{ route('admin.orders.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 7h15l-1.5 9h-12L6 7Z"/><path d="M6 7a6 6 0 0 1 12 0"/><path d="M9 21a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Zm9 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z"/></svg>
                Orders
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
            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}" href="{{ route('admin.categories.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></svg>
                Categories
            </a>
            <a class="nav-link {{ request()->routeIs('admin.brands.*') ? 'is-active' : '' }}" href="{{ route('admin.brands.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8Z"/><circle cx="7.5" cy="7.5" r="1.2"/></svg>
                Brands
            </a>
            <a class="nav-link {{ request()->routeIs('admin.colors.*') ? 'is-active' : '' }}" href="{{ route('admin.colors.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><circle cx="8.5" cy="10" r="1.3" fill="currentColor"/><circle cx="15.5" cy="10" r="1.3" fill="currentColor"/><circle cx="9" cy="15.5" r="1.3" fill="currentColor"/><circle cx="15" cy="15.5" r="1.3" fill="currentColor"/></svg>
                Colors
            </a>
            <a class="nav-link {{ request()->routeIs('admin.sizes.*') ? 'is-active' : '' }}" href="{{ route('admin.sizes.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 9V5a1 1 0 0 1 1-1h4M20 15v4a1 1 0 0 1-1 1h-4"/><path d="M4 4l16 16M7 8l1.5 1.5M10 11l1.5 1.5M13 14l1.5 1.5"/></svg>
                Sizes
            </a>
            @php
                $areaActive = request()->routeIs('admin.countries.*')
                    || request()->routeIs('admin.states.*')
                    || request()->routeIs('admin.districts.*');
            @endphp
            <button class="nav-link nav-toggle {{ $areaActive ? 'is-active' : '' }}" type="button" data-area-nav-toggle aria-expanded="{{ $areaActive ? 'true' : 'false' }}" aria-controls="area-nav-submenu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s7-5.1 7-11a7 7 0 1 0-14 0c0 5.9 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                Area Information
                <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <div class="nav-submenu" id="area-nav-submenu" data-area-nav-submenu @if (! $areaActive) hidden @endif>
                <a class="nav-link nav-sub-link {{ request()->routeIs('admin.countries.*') ? 'is-active' : '' }}" href="{{ route('admin.countries.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.7 3.8 9S14.5 18.4 12 21c-2.5-2.6-3.8-5.7-3.8-9S9.5 5.6 12 3Z"/></svg>
                    Countries
                </a>
                <a class="nav-link nav-sub-link {{ request()->routeIs('admin.states.*') ? 'is-active' : '' }}" href="{{ route('admin.states.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s7-5.1 7-11a7 7 0 1 0-14 0c0 5.9 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    States
                </a>
                <a class="nav-link nav-sub-link {{ request()->routeIs('admin.districts.*') ? 'is-active' : '' }}" href="{{ route('admin.districts.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 21h18M5 21V8l7-5 7 5v13"/><path d="M9 21v-6h6v6M9 11h.01M15 11h.01M12 8h.01"/></svg>
                    Districts
                </a>
            </div>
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

        <div class="nav-group">
            <div class="nav-label">Shop Settings</div>
            <a class="nav-link {{ request()->routeIs('admin.settings.shop-setting') ? 'is-active' : '' }}" href="{{ route('admin.settings.shop-setting') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="17" r="1.8"/><circle cx="17" cy="17" r="1.8"/></svg>
                Shop Setting
            </a>
        </div>

        <div class="sidebar-foot">
            Manage the virtual room, catalog, and theme tokens from one place.
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="menu-toggle" type="button" data-sidebar-open aria-label="Open menu" aria-expanded="false" aria-controls="admin-sidebar">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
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
                <div class="profile-menu" data-profile-menu>
                    <button class="profile-trigger" type="button" data-profile-toggle aria-haspopup="true" aria-expanded="false" aria-controls="profile-dropdown">
                        <span class="avatar">{{ $initials ?: 'A' }}</span>
                        <span class="user-meta">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ auth()->user()->email }}</span>
                        </span>
                        <svg class="profile-chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                    </button>

                    <div class="profile-dropdown" id="profile-dropdown" data-profile-dropdown role="menu" hidden>
                        <div class="profile-summary">
                            <span class="avatar">{{ $initials ?: 'A' }}</span>
                            <span>
                                <strong>{{ auth()->user()->name }}</strong>
                                <span>{{ auth()->user()->email }}</span>
                            </span>
                        </div>

                        <a class="profile-item" href="{{ route('admin.theme.edit') }}" role="menuitem">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.9 2.9l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.9-2.9l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.9-2.9l.1.1a1.7 1.7 0 0 0 1.9.3h0a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5h0a1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.9 2.9l-.1.1a1.7 1.7 0 0 0-.3 1.9v0a1.7 1.7 0 0 0 1.5 1h.1a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z"/></svg>
                            Settings
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="profile-item profile-logout" type="submit" role="menuitem">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
                                Log out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="content">
            <div class="page-head">
                <div class="page-head-text">
                    <h1>@yield('heading', 'Dashboard')</h1>
                    <p>@yield('subheading', 'Manage products and Vitrine theme')</p>
                </div>
                @yield('page-head-action')
            </div>

            @if (session('error'))
                <div class="flash-error">{{ session('error') }}</div>
            @endif

            @yield('content')

            <div class="footer-note">Copyright © {{ date('Y') }} Vitrine. All rights reserved.</div>
        </main>
    </div>
</div>

@if (session('status'))
<div class="success-modal-overlay is-open" id="success-modal" role="dialog" aria-modal="true" aria-labelledby="success-modal-title">
    <div class="success-modal">
        <span class="success-modal-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6 9 17l-5-5"/></svg>
        </span>
        <h3 id="success-modal-title">Success!</h3>
        <p>{{ session('status') }}</p>
        <button class="success-modal-btn" type="button" data-success-close>OK</button>
    </div>
</div>
@endif

<div class="delete-modal-overlay" id="delete-modal" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
    <div class="delete-modal">
        <h3 id="delete-modal-title">Delete this item?</h3>
        <p id="delete-modal-text">This cannot be undone.</p>
        <div class="delete-modal-actions">
            <button class="delete-modal-btn" type="button" data-delete-cancel>Cancel</button>
            <button class="delete-modal-btn is-delete" type="button" data-delete-confirm>Delete</button>
        </div>
    </div>
</div>

<script>
    (function () {
        var toggle = document.querySelector('[data-sidebar-open]');

        function setSidebar(open) {
            document.body.classList.toggle('sidebar-open', open);
            if (toggle) {
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
        }

        if (toggle) {
            toggle.addEventListener('click', function () {
                setSidebar(!document.body.classList.contains('sidebar-open'));
            });
        }

        document.querySelectorAll('[data-sidebar-close]').forEach(function (element) {
            element.addEventListener('click', function () {
                setSidebar(false);
            });
        });

        document.querySelectorAll('.sidebar a.nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                setSidebar(false);
            });
        });

        // Inner settings sidebar: on mobile it is a left slide-in drawer
        // opened from the page heading (elements exist only on pages that
        // render the settings sidebar, e.g. Shop Setting).
        var settingsMenuToggle = document.querySelector('[data-settings-menu-open]');

        function setSettingsMenu(open) {
            document.body.classList.toggle('settings-menu-open', open);
            if (settingsMenuToggle) {
                settingsMenuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
        }

        if (settingsMenuToggle) {
            settingsMenuToggle.addEventListener('click', function () {
                setSettingsMenu(!document.body.classList.contains('settings-menu-open'));
            });
        }

        document.querySelectorAll('[data-settings-menu-close]').forEach(function (element) {
            element.addEventListener('click', function () {
                setSettingsMenu(false);
            });
        });

        // Picking a section switches the panel, so close the drawer to
        // reveal it (same as tapping a link in the main sidebar).
        document.querySelectorAll('.settings-sidebar .settings-nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                setSettingsMenu(false);
            });
        });

        var areaNavToggle = document.querySelector('[data-area-nav-toggle]');
        var areaNavSubmenu = document.querySelector('[data-area-nav-submenu]');

        if (areaNavToggle && areaNavSubmenu) {
            areaNavToggle.addEventListener('click', function () {
                var isOpen = areaNavToggle.getAttribute('aria-expanded') === 'true';
                areaNavToggle.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
                areaNavSubmenu.hidden = isOpen;
            });
        }

        var profileMenu = document.querySelector('[data-profile-menu]');
        var profileToggle = document.querySelector('[data-profile-toggle]');
        var profileDropdown = document.querySelector('[data-profile-dropdown]');

        function setProfileMenu(open) {
            if (!profileToggle || !profileDropdown) return;
            profileDropdown.hidden = !open;
            profileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        if (profileToggle) {
            profileToggle.addEventListener('click', function () {
                setProfileMenu(profileDropdown.hidden);
            });
        }

        document.addEventListener('click', function (event) {
            if (profileMenu && !profileMenu.contains(event.target)) {
                setProfileMenu(false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                setSidebar(false);
                setSettingsMenu(false);
                setProfileMenu(false);
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 980) {
                setSidebar(false);
            }
            if (window.innerWidth > 900) {
                setSettingsMenu(false);
            }
        });
    })();
</script>

<script>
    (function () {
        var modal = document.getElementById('delete-modal');
        var titleEl = document.getElementById('delete-modal-title');
        var textEl = document.getElementById('delete-modal-text');
        var pendingForm = null;

        function openModal(form) {
            pendingForm = form;
            titleEl.textContent = form.getAttribute('data-delete-title') || 'Delete this item?';
            textEl.textContent = form.getAttribute('data-delete-text') || 'This cannot be undone.';
            modal.classList.add('is-open');
        }

        function closeModal() {
            pendingForm = null;
            modal.classList.remove('is-open');
        }

        // Delegated: AJAX-e replace howa table-er moto pore asha form-eo kaj korbe
        document.addEventListener('submit', function (event) {
            var form = event.target.closest('form.js-delete-form');
            if (!form) return;
            event.preventDefault();
            openModal(form);
        });

        modal.querySelector('[data-delete-cancel]').addEventListener('click', closeModal);
        modal.querySelector('[data-delete-confirm]').addEventListener('click', function () {
            if (pendingForm) {
                var form = pendingForm;
                closeModal();
                form.submit();
            }
        });
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    })();
</script>

<script>
    (function () {
        var successModal = document.getElementById('success-modal');
        if (!successModal) return;

        function closeSuccess() {
            successModal.classList.remove('is-open');
        }

        var closeBtn = successModal.querySelector('[data-success-close]');
        if (closeBtn) {
            closeBtn.addEventListener('click', closeSuccess);
            closeBtn.focus();
        }

        successModal.addEventListener('click', function (event) {
            if (event.target === successModal) {
                closeSuccess();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeSuccess();
            }
        });
    })();
</script>
</body>
</html>
