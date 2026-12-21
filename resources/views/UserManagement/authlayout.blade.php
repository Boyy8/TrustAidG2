<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TrustAid')</title>
    <style>
        /* Change the Module 1 colour here (login page uses the same values) */
        :root { --green:#6B46C1; --green-dark:#44337A; --green-soft:#e8f6ee; --bg:#f3f0fa; --text:#2d2742; }
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',Arial,sans-serif; }
        body { min-height:100vh; background:var(--bg); display:flex; align-items:center; justify-content:center; padding:20px; }
        .card { width:100%; max-width:480px; background:#fff; border-radius:18px; padding:40px; box-shadow:0 15px 50px rgba(0,0,0,.08); }
        .card.wide { max-width:1000px; }
        .brand { font-size:30px; font-weight:800; letter-spacing:-1px; color:var(--green); margin-bottom:22px; }
        .brand span { color:#9F7AEA; }
        h2 { color:var(--text); font-size:24px; margin-bottom:8px; }
        h3 { color:var(--text); font-size:17px; margin:30px 0 12px; padding-top:22px; border-top:1px solid #eee; }
        .sub { color:#8a8a8a; font-size:14px; margin-bottom:22px; line-height:1.6; }
        label { display:block; font-weight:600; font-size:14px; margin-bottom:8px; color:#333; }
        input[type=email], input[type=password], input[type=file], input[type=text], input[type=number], select {
            width:100%; padding:13px 14px; border:1px solid #dedede; border-radius:9px; font-size:14px; margin-bottom:16px; outline:none; background:#fff;
        }
        input:focus, select:focus { border-color:var(--green); box-shadow:0 0 0 3px rgba(107,70,193,.08); }
        input[disabled] { background:#f4f4f4; color:#888; }
        .btn { width:100%; padding:14px; background:var(--green); color:#fff; border:none; border-radius:9px; font-size:15px; font-weight:700; cursor:pointer; text-decoration:none; display:inline-block; text-align:center; }
        .btn:hover { background:var(--green-dark); }
        .btn-sm { width:auto; padding:7px 13px; font-size:12px; border-radius:7px; }
        .btn-outline { background:#fff; color:var(--green); border:1.5px solid var(--green); }
        .btn-outline:hover { background:var(--green); color:#fff; }
        .alert { padding:12px 14px; border-radius:9px; font-size:13px; margin-bottom:18px; line-height:1.6; }
        .ok { background:#e8f6ee; color:#14573f; border:1px solid #bfe3cf; }
        .err { background:#fdecee; color:#a52834; border:1px solid #f5c2c7; }
        .link { display:block; text-align:center; margin-top:18px; font-size:13px; color:var(--green); font-weight:600; text-decoration:none; }
        code { background:#f1f1f1; padding:2px 6px; border-radius:5px; font-size:12px; }

        .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(210px,1fr)); gap:14px; margin-top:6px; }
        .tile { display:block; padding:20px; background:#f5f2fb; border:1px solid #ded4f2; border-radius:14px; text-decoration:none; color:var(--text); transition:.2s; }
        .tile:hover { border-color:var(--green); transform:translateY(-2px); box-shadow:0 8px 20px rgba(107,70,193,.1); }
        .tile b { display:block; font-size:15px; margin-bottom:6px; color:var(--green); }
        .tile span { font-size:12px; color:#777; line-height:1.5; }
        .stat { padding:16px; background:#f5f2fb; border-radius:12px; text-align:center; }
        .stat b { display:block; font-size:26px; color:var(--green); }
        .stat span { font-size:12px; color:#777; }
        .scroll { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; font-size:13px; }
        th, td { text-align:left; padding:10px 8px; border-bottom:1px solid #eee; white-space:nowrap; }
        th { color:#555; font-size:11px; text-transform:uppercase; letter-spacing:.4px; }
        .pill { padding:3px 9px; border-radius:20px; font-size:11px; font-weight:700; }
        .p-green { background:#e8f6ee; color:#14573f; }
        .p-red { background:#fdecee; color:#a52834; }
        .p-grey { background:#eee; color:#666; }
        .inline { display:inline; }
        .top { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; }
    </style>
</head>
<body>
    <div class="card @yield('cardclass')">
        <div class="brand">Trust<span>Aid.</span></div>
        @if (session('status')) <div class="alert ok">{{ session('status') }}</div> @endif
        @if ($errors->any()) <div class="alert err">@foreach ($errors->all() as $e) {{ $e }}<br> @endforeach</div> @endif
        @yield('content')
    </div>
</body>
</html>