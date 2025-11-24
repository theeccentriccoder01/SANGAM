<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Admin')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        @yield('head')
    <style>
        body { background:#0f1115; color:#e5e7eb; font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,sans-serif; }
        .admin-container { max-width:1200px; margin:40px auto 80px; padding:0 24px; }
        .admin-grid { display:grid; gap:28px; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); }
        .admin-card { background:#1c1f26; border:1px solid #2a2f39; border-radius:14px; padding:20px 20px 22px; box-shadow:0 4px 18px -4px rgba(0,0,0,.45),0 2px 6px -2px rgba(0,0,0,.4); position:relative; overflow:hidden; }
        .admin-card:before { content:""; position:absolute; inset:0; background:linear-gradient(135deg,rgba(255,255,255,0.04),rgba(255,255,255,0)); pointer-events:none; }
        .admin-card h3 { margin:0 0 6px; font-size:18px; font-weight:600; letter-spacing:.5px; }
        .admin-card p { margin:0 0 14px; font-size:13px; line-height:1.5; color:#94a3b8; }
        .admin-card a.btn { display:inline-flex; align-items:center; gap:6px; background:#dc2626; color:#fff; padding:8px 14px; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; letter-spacing:.4px; box-shadow:0 2px 8px -2px rgba(220,38,38,.55); transition:.25s; }
        .admin-card a.btn:hover { background:#ef4444; box-shadow:0 4px 12px -2px rgba(239,68,68,.6); transform:translateY(-2px); }
        .admin-head { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px; margin-bottom:34px; }
        .admin-head h1 { font-size:30px; font-weight:700; letter-spacing:.7px; margin:0; background:linear-gradient(92deg,#fff,#f87171 55%,#dc2626); -webkit-background-clip:text; color:transparent; }
        .admin-head .logout-form button { background:#374151; border:1px solid #475569; color:#f8fafc; padding:8px 14px; font-size:13px; font-weight:600; border-radius:8px; display:flex; align-items:center; gap:6px; cursor:pointer; transition:.25s; }
        .admin-head .logout-form button:hover { background:#dc2626; border-color:#dc2626; }
    .flash { border:1px solid #334155; background:#1e293b; padding:12px 16px; border-radius:10px; margin:-4px 0 30px; font-size:14px; color:#e2e8f0; }
            /* Dark theme table/card overrides for admin pages */
            .admin-container .card { background:#1c1f26; border:1px solid #2a2f39; color:#e5e7eb; }
            .admin-container .pad { color:#e5e7eb; }
            .admin-container table { width:100%; color:#e5e7eb; border-collapse: separate; border-spacing: 0; }
            .admin-container thead th { background:#dc2626; color:#fff; padding:10px; }
            .admin-container tbody td { background:#111827; color:#e5e7eb; padding:10px; }
            .admin-container tbody tr + tr td { border-top:1px solid #2a2f39; }
        .flash strong { color:#fff; }
        .foot-note { margin-top:60px; font-size:11px; opacity:.4; text-align:center; letter-spacing:.5px; }
    /* Pagination (Laravel default) */
    nav[role="navigation"] { display:flex; align-items:center; justify-content:flex-start; gap:10px; margin:14px 0; }
    nav[role="navigation"] > div:first-child { display:none; } /* hide small-screen summary dup if present */
    nav[role="navigation"] svg { width:14px; height:14px; display:inline-block; vertical-align:middle; }
    nav[role="navigation"] a, nav[role="navigation"] span { font-size:13px; color:#cbd5e1; }
    nav[role="navigation"] a { text-decoration:none; padding:4px 8px; border-radius:6px; background:#111827; border:1px solid #334155; }
    nav[role="navigation"] a:hover { background:#1f2937; }
    nav[role="navigation"] span[aria-current="page"] { background:#334155; color:#fff; padding:4px 8px; border-radius:6px; }
    /* Ensure any stray large arrows are constrained */
    nav[role="navigation"] a > * { line-height:1; }
    nav[role="navigation"] a svg path { stroke: currentColor; }
        @media (max-width:640px){ .admin-head h1 { font-size:22px; } .admin-container{padding:0 16px;} }
    </style>
</head>
<body>
    <div class="admin-container">
        @yield('content')
        @if (!View::hasSection('hide_admin_footnote'))
        <div class="foot-note">@yield('admin_foot_note', 'Admin Interface • Minimal shell (header/footer removed)')</div>
        @endif
    </div>
</body>
</html>
