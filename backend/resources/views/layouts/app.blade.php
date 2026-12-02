<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Vitrine Admin')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f3f5f9;
            --ink: #17233b;
            --muted: #64748b;
            --card: #ffffff;
            --line: #e0e6ef;
            --accent: #3273f6;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, system-ui, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(900px 420px at 80% -10%, rgba(50,115,246,.12), transparent 55%),
                radial-gradient(700px 380px at 10% 110%, rgba(236,72,153,.07), transparent 50%),
                var(--bg);
        }
        a { color: inherit; }
        .shell { width: min(960px, calc(100% - 2rem)); margin: 0 auto; padding: 2.5rem 0 3rem; }
        .card {
            background: linear-gradient(180deg, rgba(50,115,246,.03), transparent 45%), var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 1.75rem;
            box-shadow: 0 18px 40px rgba(23,35,59,.08);
        }
        .muted { color: var(--muted); }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
            border: 0; border-radius: 999px; padding: .85rem 1.25rem;
            background: linear-gradient(135deg, #3273f6, #6d5cff);
            color: #fff; font-weight: 650; cursor: pointer; text-decoration: none;
            box-shadow: 0 10px 24px rgba(50,115,246,.25);
        }
        .field { display: grid; gap: .45rem; margin-bottom: 1rem; }
        .field label { font-size: .9rem; font-weight: 600; color: #334155; }
        .field input {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 6px;
            padding: .85rem 1rem;
            background: #ffffff;
            color: #17233b;
            font: inherit;
            caret-color: #17233b;
        }
        .field input:focus { outline: none; border-color: #3273f6; box-shadow: 0 0 0 4px rgba(50,115,246,.14); }
        .field input::placeholder { color: #9aa7ba; }
        .error { color: #b91c1c; font-size: .875rem; margin: 0; }
        .brand { font-weight: 800; letter-spacing: .08em; text-transform: uppercase; color: #2456c8; }
    </style>
</head>
<body>
    <div class="shell">
        @yield('content')
    </div>
</body>
</html>
