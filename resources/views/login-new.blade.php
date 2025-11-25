<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SANGAM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; min-height:100vh; background:#fff; color:#1a202c; }
        .layout-shell { max-width:1440px; margin:0 auto; padding:40px 48px; }
        .split-wrapper { display:flex; width:100%; border:1px solid #f5d3db; border-radius:40px; overflow:hidden; background:#ffffff; box-shadow:0 30px 80px -30px rgba(220,20,60,.18), 0 12px 36px -6px rgba(220,20,60,.12); }
        .left-pane {
            flex:0 0 54%;
            display:flex; flex-direction:column;
            padding:56px 58px 54px;
            background:linear-gradient(125deg,#fff 0%,#fff 55%,#ffe8ed 100%);
            position:relative;
        }
        .brand-block { z-index:2; }
        .brand-title { font-size:70px; line-height:1; font-weight:800; letter-spacing:-2px; background:linear-gradient(90deg,#DC143C,#ff2b55); -webkit-background-clip:text; color:transparent; margin-bottom:28px; }
        .brand-sub { font-size:18px; max-width:520px; font-weight:500; color:#3d3d46; line-height:1.4; }
    .feature-panel { margin-top:56px; z-index:2; background:#ffffff; border:1px solid #f5d3db; padding:30px 34px 34px; border-radius:30px; box-shadow:0 10px 34px -10px rgba(220,20,60,.18); }
    .feature-heading { font-size:14px; font-weight:800; text-transform:uppercase; letter-spacing:1.6px; color:#DC143C; margin-bottom:20px; }
    .features-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(190px,1fr)); gap:20px 22px; }
    .feature-card { background:#fff; border:1px solid #f5d3db; border-radius:22px; padding:18px 20px; display:flex; flex-direction:row; gap:16px; align-items:center; text-align:left; min-height:110px; box-shadow:0 6px 18px -8px rgba(220,20,60,.15); transition:.3s; position:relative; }
    .feature-card:before { content:""; position:absolute; inset:0; border-radius:inherit; background:linear-gradient(135deg,rgba(220,20,60,.14),rgba(255,43,85,.05)); opacity:0; transition:.35s; }
    .feature-card:hover:before { opacity:1; }
    .feature-icon { width:40px; height:40px; display:flex; align-items:center; justify-content:center; color:#DC143C; flex-shrink:0; }
    .feature-icon svg { width:30px; height:30px; stroke-width:1.75; }
    .feature-text-wrap { flex:1; position:relative; z-index:1; }
    .feature-title { font-size:13px; font-weight:800; letter-spacing:.5px; margin-bottom:4px; text-transform:uppercase; color:#1f2732; }
    .feature-desc { font-size:12.5px; line-height:1.35; color:#4a5568; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
        /* Right / Form */
    .right-pane { flex:1; background:#ffffff; display:flex; flex-direction:column; justify-content:center; align-items:center; padding:60px 54px 70px; position:relative; border-left:1px solid #f5d3db; }
    .right-pane-inner { width:100%; max-width:360px; margin:0 auto; }
    @media (max-width:480px){ .right-pane-inner { max-width:100%; } }
    .login-card-header { text-align:center; margin-bottom:34px; }
        .login-title { font-size:32px; font-weight:800; letter-spacing:-1px; color:#1f2732; }
        .login-sub { font-size:14px; font-weight:500; color:#5f6b7a; margin-top:6px; }
        form { width:100%; }
        .form-group { margin-bottom:22px; }
        .form-label { font-size:13px; font-weight:700; letter-spacing:.5px; color:#2d3748; display:flex; align-items:center; gap:6px; margin-bottom:7px; text-transform:uppercase; }
        .form-input { width:100%; padding:15px 18px; border:2px solid #e2e8f0; border-radius:14px; font-size:15px; transition:.3s; background:#fdfdfd; }
        .form-input:focus { border-color:#DC143C; outline:none; box-shadow:0 0 0 4px rgba(220,20,60,.15); }
        .input-hint { font-size:12px; font-style:italic; color:#6b7280; margin-top:6px; }
        .alert { padding:16px 20px; border-radius:18px; margin-bottom:28px; font-size:14px; font-weight:600; display:flex; align-items:flex-start; gap:10px; line-height:1.3; }
        .alert-danger { background:#ffe1e3; color:#b21732; border:1px solid #ffccd2; }
        .alert-success { background:#d9fbe7; color:#236b3b; border:1px solid #a1e9be; }
        .login-button { width:100%; background:linear-gradient(135deg,#DC143C,#ff2b55); border:none; border-radius:16px; padding:16px 22px; color:#fff; font-size:16px; font-weight:700; letter-spacing:.5px; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:10px; box-shadow:0 14px 32px -8px rgba(220,20,60,.45); transition:.35s; }
        .login-button:hover { transform:translateY(-3px); box-shadow:0 18px 40px -10px rgba(220,20,60,.55); }
        .footer-note { margin-top:36px; text-align:center; font-size:12px; color:#6c7682; }
        /* Responsive */
        @media (max-width:1400px){ .left-pane { flex:0 0 52%; } }
        @media (max-width:1200px){ .brand-title { font-size:56px; } .left-pane { padding:48px 50px; } }
        @media (max-width:1080px){ .left-pane { flex:0 0 50%; } }
        @media (max-width:1000px){ .layout-shell { padding:34px 30px; } .split-wrapper { flex-direction:column; border-radius:34px; } .right-pane { flex:none; max-width:100%; width:100%; padding:50px 40px 70px; border-left:none; border-top:1px solid #f5d3db; } .left-pane { padding:58px 42px 70px; } .feature-panel { margin-top:54px; } }
        @media (max-width:640px){ .brand-title { font-size:44px; } .brand-sub { font-size:15px; } .left-pane { padding:44px 32px 56px; } .right-pane { padding:46px 28px 60px; } .features-grid { grid-template-columns:repeat(auto-fill,minmax(150px,1fr)); } }
    </style>
</head>
<body>
    <div class="layout-shell">
        <div class="split-wrapper">
        <!-- LEFT SIDE -->
        <div class="left-pane">
            <div class="brand-block">
                <h1 class="brand-title">SANGAM</h1>
                <p class="brand-sub">Shoolini Association of Networking, Growth & Mentorship – a trusted ecosystem where alumni, students and faculty collaborate to accelerate careers, ventures and meaningful connections.</p>
            </div>
            <div class="feature-panel">
                <div class="feature-heading">Key Pillars</div>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon" data-lucide="share-2"></div>
                        <div class="feature-text-wrap">
                            <div class="feature-title">Network</div>
                            <div class="feature-desc">Discover & connect with the wider Shoolini community globally.</div>
                        </div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon" data-lucide="handshake"></div>
                        <div class="feature-text-wrap">
                            <div class="feature-title">Referrals</div>
                            <div class="feature-desc">Leverage alumni-backed job & internship referral loops.</div>
                        </div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon" data-lucide="graduation-cap"></div>
                        <div class="feature-text-wrap">
                            <div class="feature-title">Mentorship</div>
                            <div class="feature-desc">Seek or offer guidance through curated mentor pathways.</div>
                        </div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon" data-lucide="rocket"></div>
                        <div class="feature-text-wrap">
                            <div class="feature-title">Opportunities</div>
                            <div class="feature-desc">Access curated roles, internships & collaborative projects.</div>
                        </div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon" data-lucide="users"></div>
                        <div class="feature-text-wrap">
                            <div class="feature-title">Communities</div>
                            <div class="feature-desc">Join interest & location based cohorts for deeper interaction.</div>
                        </div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon" data-lucide="trending-up"></div>
                        <div class="feature-text-wrap">
                            <div class="feature-title">Growth</div>
                            <div class="feature-desc">Upskill with peer learning, events & shared resources.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE -->
                <div class="right-pane">
                    <div class="right-pane-inner">
                        <div class="login-card-header">
                <h2 class="login-title">Welcome Back</h2>
                <p class="login-sub">Use your credentials sent to your registered email</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

                        <form action="{{ route('login.submit') }}" method="POST" id="loginForm">
                @csrf
                <div class="form-group">
                    <label for="identifier" class="form-label"><i class="fas fa-id-badge" style="color:#DC143C;"></i> ID / Registration Number</label>
                    <input type="text" id="identifier" name="identifier" class="form-input" placeholder="Enter your ID or registration number" value="{{ old('identifier') }}" required autocomplete="username">
                    <div class="input-hint">Use your unique ID sent to your email</div>
                </div>
                <div class="form-group" style="position:relative;">
                    <label for="password" class="form-label"><i class="fas fa-lock" style="color:#DC143C;"></i> Password</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Enter the password" required autocomplete="current-password">
                    <button type="button" id="togglePassword" aria-label="Show password" style="position:absolute; right:14px; top:44px; background:transparent; border:none; cursor:pointer; color:#6b7280;">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <button type="submit" class="login-button" id="loginBtn">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Sign In</span>
                </button>
            </form>
                        <div class="footer-note">&copy; {{ date('Y') }} SANGAM. All rights reserved.</div>
                    </div>
        </div>
        </div>
    </div>
    <script>
        document.getElementById('identifier').addEventListener('input', function(e){
            const value = e.target.value.trim();
            const hint = e.target.nextElementSibling;
            if (/^ALM\d+$/i.test(value)) { hint.textContent='Alumni ID detected'; hint.style.color='#059669'; }
            else if (/^STU\d+$/i.test(value)) { hint.textContent='Student ID detected'; hint.style.color='#059669'; }
            else if (/^FAC\d+$/i.test(value)) { hint.textContent='Faculty ID detected'; hint.style.color='#059669'; }
            else { hint.textContent='Use your unique ID sent to your email'; hint.style.color='#6b7280'; }
        });
        // Password visibility toggle
        const toggleBtn = document.getElementById('togglePassword');
        const pwdInput = document.getElementById('password');
        toggleBtn.addEventListener('click', () => {
            const type = pwdInput.getAttribute('type') === 'password' ? 'text' : 'password';
            pwdInput.setAttribute('type', type);
            toggleBtn.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
            toggleBtn.setAttribute('aria-label', type === 'password' ? 'Show password' : 'Hide password');
        });
        // Prevent double submit
        const form = document.getElementById('loginForm');
        form.addEventListener('submit', () => {
            const btn = document.getElementById('loginBtn');
            btn.disabled = true; btn.style.opacity = '.7';
        });
        if (window.lucide) { lucide.createIcons(); }
    </script>
</body>
</html>
