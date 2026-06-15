<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - QLRL</title>
    <style>
        :root { --bg:#f5f7fb; --panel:#fff; --line:#e3e9f3; --text:#18324f; --muted:#8290a8; --blue:#0f62fe; --green:#16a34a; --red:#dc2626; }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--bg); color:var(--text); font-family:Segoe UI, Arial, sans-serif; }
        header { height:68px; display:flex; align-items:center; justify-content:space-between; padding:0 28px; background:var(--panel); border-bottom:1px solid var(--line); position:sticky; top:0; z-index:10; }
        .brand { font-size:20px; font-weight:900; }
        nav { display:flex; gap:10px; align-items:center; }
        nav a, .logout { color:var(--text); text-decoration:none; border:1px solid var(--line); background:#fff; border-radius:8px; padding:9px 12px; font-weight:700; cursor:pointer; }
        main { max-width:1280px; margin:0 auto; padding:28px; }
        h1 { margin:0 0 8px; font-size:28px; }
        .muted { color:var(--muted); }
        .grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:16px; }
        .card { background:var(--panel); border:1px solid var(--line); border-radius:8px; padding:18px; box-shadow:0 8px 20px rgba(30,45,70,.04); }
        .section { margin-top:20px; }
        table { width:100%; border-collapse:collapse; background:#fff; }
        th, td { padding:12px; border-bottom:1px solid var(--line); text-align:left; vertical-align:top; font-size:14px; }
        th { color:var(--muted); text-transform:uppercase; font-size:12px; }
        input, select, textarea { width:100%; border:1px solid var(--line); border-radius:7px; padding:9px 10px; font:inherit; }
        textarea { resize:vertical; }
        .btn { border:0; border-radius:8px; padding:10px 14px; background:var(--blue); color:#fff; font-weight:800; cursor:pointer; text-decoration:none; display:inline-flex; }
        .btn.secondary { background:#eef3fb; color:var(--text); border:1px solid var(--line); }
        .btn.danger { background:var(--red); }
        .alert { padding:12px 14px; border-radius:8px; margin:16px 0; font-weight:700; }
        .success { background:#ecfdf3; color:#166534; border:1px solid #bbf7d0; }
        .error { background:#fef2f2; color:#991b1b; border:1px solid #fecaca; }
        .actions { display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
        .two { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        @media (max-width:900px){ .grid,.two{grid-template-columns:1fr;} header{height:auto; align-items:flex-start; gap:12px; flex-direction:column; padding:16px;} }
    </style>
</head>
<body>
    <header>
        <div class="brand">QLRL Sinh viên</div>
        <nav>
            <a href="/admin">Admin</a>
            <a href="/student">Sinh viên</a>
            <a href="/advisor">Cố vấn</a>
            <a href="/pctsv">CTSV</a>
            @auth
                <form action="/logout" method="POST">
                    @csrf
                    <button class="logout" type="submit">Đăng xuất</button>
                </form>
            @endauth
        </nav>
    </header>
    <main>
        @if(session('success')) <div class="alert success">{{ session('success') }}</div> @endif
        @if($errors->any()) <div class="alert error">{{ $errors->first() }}</div> @endif
        @yield('content')
    </main>
</body>
</html>
