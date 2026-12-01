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
            --bg: #0f1115;
            --ink: #f3f5f9;
            --muted: #8b93a7;
            --card: #1a1d26;
            --line: rgba(255,255,255,.08);
            --accent: #4f8cff;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, system-ui, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(900px 420px at 80% -10%, rgba(79,140,255,.18), transparent 55%),
                radial-gradient(700px 380px at 10% 110%, rgba(236,72,153,.1), transparent 50%),
                var(--bg);
        }
        a { color: inherit; }
        .shell { width: min(960px, calc(100% - 2rem)); margin: 0 auto; padding: 2.5rem 0 3rem; }
        .card {
            background: linear-gradient(180deg, rgba(255,255,255,.04), transparent 45%), var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 1.75rem;
            box-shadow: 0 18px 40px rgba(0,0,0,.28);
        }
        .muted { color: var(--muted); }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
            border: 0; border-radius: 999px; padding: .85rem 1.25rem;
            background: linear-gradient(135deg, #4f8cff, #6d5cff);
            color: #fff; font-weight: 650; cursor: pointer; text-decoration: none;
            box-shadow: 0 10px 24px rgba(79,140,255,.28);
        }
        .field { display: grid; gap: .45rem; margin-bottom: 1rem; }
        .field label { font-size: .9rem; font-weight: 600; color: #d7deec; }
        .field input {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: .85rem 1rem;
            background: #0f1218;
            color: #f3f5f9;
            font: inherit;
            caret-color: #f3f5f9;
        }
        .field input::placeholder { color: #7b8498; }
        .error { color: #fca5a5; font-size: .875rem; margin: 0; }
        .brand { font-weight: 800; letter-spacing: .08em; text-transform: uppercase; color: #9db0ff; }
    </style>
</head>
<body>
    <div class="shell">
        @yield('content')
    </div>
</body>
</html>
