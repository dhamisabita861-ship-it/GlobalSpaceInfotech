<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Error') | {{ config('app.name', 'GlobalSpaceInfotech') }}</title>
    <meta name="robots" content="noindex">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 2rem;
            background: radial-gradient(700px 360px at 20% 0%, rgba(79, 70, 229, .16), transparent 60%), #f6f7fb;
            color: #0f172a;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .card {
            width: min(560px, 100%);
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 2.5rem;
            text-align: center;
            box-shadow: 0 30px 70px rgba(15, 23, 42, .12);
        }
        .brand { display: inline-flex; align-items: center; gap: .6rem; font-weight: 800; letter-spacing: -.03em; margin-bottom: 1.5rem; text-decoration: none; color: inherit; }
        .mark { display: grid; place-items: center; width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, #4f46e5, #06b6d4); color: #fff; }
        .code { font-size: 4rem; font-weight: 800; line-height: 1; letter-spacing: -.05em; color: #4f46e5; margin-bottom: .5rem; }
        h1 { font-size: 1.2rem; margin: 0 0 .6rem; }
        p { color: #64748b; font-size: .94rem; margin: 0 0 1.5rem; }
        .actions { display: flex; flex-wrap: wrap; gap: .6rem; justify-content: center; }
        .btn { display: inline-block; padding: .65rem 1.1rem; border-radius: 10px; font-weight: 600; font-size: .9rem; text-decoration: none; }
        .primary { background: #4f46e5; color: #fff; }
        .ghost { border: 1px solid #e2e8f0; color: #0f172a; background: #fff; }
    </style>
</head>
<body>
    <div class="card">
        <a href="{{ url('/') }}" class="brand"><span class="mark">G</span> GlobalSpaceInfotech</a>
        <div class="code">@yield('code')</div>
        <h1>@yield('heading')</h1>
        <p>@yield('message')</p>
        <div class="actions">
            <a href="{{ url('/') }}" class="btn primary">Back to home</a>
            <a href="{{ url('/contact') }}" class="btn ghost">Contact support</a>
        </div>
    </div>
</body>
</html>
