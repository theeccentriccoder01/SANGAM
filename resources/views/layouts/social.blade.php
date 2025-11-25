<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SANGAM Social' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ asset('css/social/college-dashboard.css') }}?v={{ @filemtime(public_path('css/social/college-dashboard.css')) }}" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @stack('head')
    <style>
        .clubs-page-container{max-width:1180px;margin:0 auto;padding:110px 30px 80px;}
        @media (max-width:780px){.clubs-page-container{padding:110px 18px 70px;}}
        .clubs-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:26px;}
        .club-card{background:#fff;border:1px solid #f1f5f9;border-radius:24px;padding:22px 22px 24px;display:flex;flex-direction:column;gap:16px;position:relative;box-shadow:0 10px 34px -14px rgba(220,20,60,.18);text-decoration:none;transition:.35s;}
        .club-card:hover{transform:translateY(-4px);box-shadow:0 20px 46px -16px rgba(220,20,60,.28);}
        .club-logo-box{width:60px;height:60px;border-radius:18px;overflow:hidden;background:#ffe6eb;display:flex;align-items:center;justify-content:center;font-weight:700;color:#dc143c;font-size:20px;flex-shrink:0;}
        .club-desc{font-size:13px;line-height:1.45;color:#4b5563;display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden;min-height:70px;}
        .badge-pill{display:inline-block;background:#dc143c;color:#fff;font-size:10px;font-weight:700;padding:4px 10px;border-radius:20px;letter-spacing:.6px;text-transform:uppercase;}
        .apply-btn-main{background:linear-gradient(135deg,#DC143C,#ff2b55);color:#fff;border:none;padding:14px 26px;border-radius:18px;font-weight:700;font-size:14px;cursor:pointer;letter-spacing:.5px;box-shadow:0 10px 28px -8px rgba(220,20,60,.55);transition:.3s;}
        .apply-btn-main:hover{transform:translateY(-3px);box-shadow:0 14px 38px -10px rgba(220,20,60,.6);}
    .club-block{background:#ffffff;border:1px solid #e5e7eb;border-radius:24px;padding:34px 36px 40px;box-shadow:0 8px 28px -10px rgba(17,24,39,.15);}
        .light-section{background:#fff;border:1px solid #f1f5f9;border-radius:22px;padding:24px 26px;}
        .key-people-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px;margin-top:6px;}
        .people-card{background:#fff;border:1px solid #f1f5f9;border-radius:20px;padding:14px 16px;box-shadow:0 6px 20px -10px rgba(0,0,0,.08);}
        .status-chip{background:#f1f5f9;color:#374151;padding:4px 12px;font-size:11px;font-weight:600;border-radius:18px;letter-spacing:.5px;text-transform:uppercase;}
        .status-chip.member{background:#dcfce7;color:#166534;}
        .status-chip.pending{background:#fef9c3;color:#854d0e;}
        #applyPanel textarea,#applyPanel input{background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:14px 16px;font-size:14px;color:#1f2937;}
        #applyPanel input:focus,#applyPanel textarea:focus{outline:none;border-color:#dc143c;box-shadow:0 0 0 3px rgba(220,20,60,.25);}
    </style>
</head>
<body>
<div class="dashboard-container">
    @include('components.social.header')
    <main>
        @yield('content')
    </main>
</div>
<script>if(window.lucide){lucide.createIcons();}</script>
@stack('scripts')
</body>
</html>
