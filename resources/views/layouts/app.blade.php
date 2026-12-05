<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <style>
        :root { --accent: #c2185b; --border: #d0d4da; --error: #b00020; --ok: #1b5e20; }
        * { box-sizing: border-box; }
        body { margin: 0; font: 16px/1.5 system-ui, sans-serif; color: #1f2328; background: #f6f8fa; }
        main { max-width: 34rem; margin: 3rem auto; padding: 2rem; background: #fff; border: 1px solid var(--border); border-radius: 12px; }
        h1 { margin-top: 0; font-size: 1.6rem; }
        label { display: block; margin: 1rem 0 .25rem; font-weight: 600; }
        input, textarea { width: 100%; padding: .6rem .75rem; border: 1px solid var(--border); border-radius: 8px; font: inherit; }
        textarea { min-height: 9rem; resize: vertical; }
        [aria-invalid="true"] { border-color: var(--error); }
        .hint { margin: .25rem 0 0; font-size: .875rem; color: #57606a; }
        .error { margin: .25rem 0 0; font-size: .875rem; color: var(--error); }
        .alert { padding: .75rem 1rem; border-radius: 8px; background: #e8f5e9; color: var(--ok); }
        button { margin-top: 1.5rem; width: 100%; padding: .75rem; border: 0; border-radius: 8px; background: var(--accent); color: #fff; font: inherit; font-weight: 600; cursor: pointer; }
        button:hover { filter: brightness(1.1); }
    </style>
</head>
<body>
    <main>
        @yield('content')
    </main>
</body>
</html>
