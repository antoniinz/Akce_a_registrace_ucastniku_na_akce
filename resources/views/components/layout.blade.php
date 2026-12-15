@props(['title' => null])
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title . ' – ' : '' }}Katalog akcí</title>
    <style>
        :root { --bg:#f6f7f9; --card:#fff; --text:#1d2330; --muted:#6a7385; --line:#e2e5ec; --brand:#2f5bea; --ok:#1c8a4c; --bad:#c0392b; --warn:#b7791f; }
        @media (prefers-color-scheme: dark) {
            :root { --bg:#12151c; --card:#1b202b; --text:#e8ebf2; --muted:#98a1b5; --line:#2c3342; --brand:#6b8cff; --ok:#4cc382; --bad:#ff7b6b; --warn:#e6b75a; }
        }
        * { box-sizing: border-box; }
        body { margin:0; font:16px/1.5 system-ui, -apple-system, "Segoe UI", sans-serif; background:var(--bg); color:var(--text); }
        a { color:var(--brand); }
        header.top { background:var(--card); border-bottom:1px solid var(--line); }
        header.top .in, main { max-width:1100px; margin:0 auto; padding:1rem; }
        header.top .in { display:flex; flex-wrap:wrap; gap:.75rem 1.5rem; align-items:center; justify-content:space-between; }
        header.top strong { font-size:1.15rem; }
        nav a { margin-right:1rem; text-decoration:none; font-weight:500; }
        h1 { margin:.25rem 0 1rem; font-size:1.6rem; }
        .grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(260px, 1fr)); gap:1rem; }
        .card { background:var(--card); border:1px solid var(--line); border-radius:12px; padding:1rem; display:flex; flex-direction:column; gap:.5rem; }
        .card h3 { margin:0; font-size:1.1rem; }
        .meta { color:var(--muted); font-size:.92rem; }
        .badge { display:inline-block; padding:.1rem .55rem; border-radius:999px; font-size:.8rem; font-weight:600; border:1px solid currentColor; }
        .badge.ok { color:var(--ok); } .badge.bad { color:var(--bad); } .badge.warn { color:var(--warn); }
        .btn { display:inline-block; padding:.5rem .9rem; border-radius:8px; border:1px solid var(--brand); background:var(--brand); color:#fff; text-decoration:none; font:inherit; cursor:pointer; }
        .btn.ghost { background:transparent; color:var(--brand); }
        .btn.danger { background:var(--bad); border-color:var(--bad); }
        .card .btn { margin-top:auto; text-align:center; }
        form.filter { display:flex; flex-wrap:wrap; gap:.75rem; align-items:flex-end; margin-bottom:1.25rem; }
        label { display:block; font-weight:500; margin-bottom:.2rem; }
        input[type=text], input[type=email], input[type=number], input[type=month], input[type=datetime-local], select {
            width:100%; padding:.5rem .6rem; border:1px solid var(--line); border-radius:8px; background:var(--card); color:var(--text); font:inherit; }
        .field { margin-bottom:1rem; }
        .error { color:var(--bad); font-size:.9rem; margin-top:.2rem; }
        .flash { background:color-mix(in srgb, var(--ok) 15%, transparent); border:1px solid var(--ok); padding:.6rem .9rem; border-radius:8px; margin-bottom:1rem; }
        .alert { background:color-mix(in srgb, var(--bad) 12%, transparent); border:1px solid var(--bad); padding:.6rem .9rem; border-radius:8px; margin-bottom:1rem; }
        .panel { background:var(--card); border:1px solid var(--line); border-radius:12px; padding:1.25rem; }
        .two { display:grid; gap:1.25rem; grid-template-columns:1fr; }
        @media (min-width: 800px) { .two { grid-template-columns:3fr 2fr; } }
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        th, td { text-align:left; padding:.5rem .6rem; border-bottom:1px solid var(--line); white-space:nowrap; }
        .pager { display:flex; justify-content:space-between; align-items:center; margin-top:1.25rem; }
        .actions { display:flex; gap:.5rem; flex-wrap:wrap; }
        .actions form { margin:0; }
    </style>
</head>
<body>
<header class="top">
    <div class="in">
        <strong>📅 Katalog akcí</strong>
        <nav>
            <a href="{{ route('events.index') }}">Nadcházející akce</a>
            <a href="{{ route('admin.events.index') }}">Správa</a>
        </nav>
    </div>
</header>
<main>
    @if (session('status'))
        <div class="flash" role="status">{{ session('status') }}</div>
    @endif
    {{ $slot }}
</main>
</body>
</html>
