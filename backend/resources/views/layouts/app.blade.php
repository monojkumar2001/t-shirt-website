<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Vitrine Admin')</title>
    <style>
        :root {
            --bg: #e8e1d6;
            --ink: #1a1714;
            --muted: #6b635a;
            --card: #f7f3ec;
            --accent: #2f5d50;
            --line: #d4cbbd;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", system-ui, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(47, 93, 80, 0.12), transparent 40%),
                linear-gradient(160deg, #efe8dc, var(--bg) 45%, #ddd4c6);
        }
        a { color: inherit; }
        .shell { width: min(960px, calc(100% - 2rem)); margin: 0 auto; padding: 2.5rem 0 3rem; }
        .card {
            background: color-mix(in srgb, var(--card) 92%, white);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 1.75rem;
            box-shadow: 0 18px 40px rgba(26, 23, 20, 0.08);
        }
        .muted { color: var(--muted); }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            border: 0;
            border-radius: 999px;
            padding: .85rem 1.25rem;
            background: var(--accent);
            color: #f7f3ec;
            font-weight: 650;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-ghost {
            background: transparent;
            color: var(--ink);
            border: 1px solid var(--line);
        }
        .field { display: grid; gap: .45rem; margin-bottom: 1rem; }
        .field label { font-size: .9rem; font-weight: 600; }
        .field input {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: .85rem 1rem;
            background: #fff;
            font: inherit;
        }
        .error { color: #9b2c2c; font-size: .875rem; margin: 0; }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .brand { font-weight: 800; letter-spacing: .04em; text-transform: uppercase; }
        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }
        .stat {
            padding: 1.1rem 1.2rem;
            border-radius: 14px;
            background: #fff;
            border: 1px solid var(--line);
        }
        .stat strong { display: block; font-size: 1.8rem; line-height: 1; margin-bottom: .35rem; }
        @media (max-width: 720px) {
            .stats { grid-template-columns: 1fr; }
            .topbar { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
    <div class="shell">
        @yield('content')
    </div>
</body>
</html>
