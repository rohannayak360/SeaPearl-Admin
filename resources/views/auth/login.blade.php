<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VTHMS Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

   <style>
        :root {
            --primary-blue: #3b82f6;
            --primary-green: #22c55e;
            --dark-bg: #0f172a;
            --card-bg: rgba(12, 20, 24, 0.78);
            --accent-teal: #2fc6b6;
            --accent-amber: #f2b36b;
            --accent-night: #0b1215;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

            /* Modern hotel / restaurant ambience */
            background:
                radial-gradient(1200px 700px at 12% 8%, rgba(47, 198, 182, 0.18) 0%, transparent 60%),
                radial-gradient(900px 600px at 88% 6%, rgba(242, 179, 107, 0.16) 0%, transparent 60%),
                radial-gradient(1000px 700px at 50% 100%, rgba(8, 18, 21, 0.9) 0%, transparent 70%),
                linear-gradient(160deg, #0b1215 0%, #0f1a1f 45%, #12262b 100%);
            background-repeat: no-repeat;
            background-size: cover;
            position: relative;
            overflow: hidden;
        }
        body::before,
        body::after {
            content: "";
            position: absolute;
            inset: -20%;
            background-repeat: no-repeat;
            pointer-events: none;
            z-index: 0;
        }
        body::before {
            background:
                linear-gradient(180deg, rgba(4, 20, 24, 0.75) 0%, rgba(4, 20, 24, 0.35) 45%, rgba(4, 20, 24, 0.15) 100%),
                radial-gradient(900px 500px at 75% 25%, rgba(16, 90, 92, 0.35) 0%, transparent 60%),
                radial-gradient(1000px 600px at 15% 40%, rgba(10, 70, 72, 0.35) 0%, transparent 65%);
            animation: glowShift 22s ease-in-out infinite;
        }
        body::after {
            background:
                radial-gradient(1200px 500px at 50% 85%, rgba(0, 0, 0, 0.5) 0%, transparent 70%),
                radial-gradient(900px 450px at 10% 85%, rgba(0, 0, 0, 0.4) 0%, transparent 70%),
                radial-gradient(900px 500px at 90% 90%, rgba(0, 0, 0, 0.4) 0%, transparent 70%),
                repeating-linear-gradient(115deg, rgba(255, 255, 255, 0.03) 0 2px, rgba(0, 0, 0, 0.04) 2px 6px);
            mix-blend-mode: soft-light;
            opacity: 0.5;
            animation: hazeDrift 26s linear infinite;
        }
        @keyframes glowShift {
            0% { transform: translate3d(0, 0, 0) scale(1); }
            50% { transform: translate3d(2%, -1%, 0) scale(1.04); }
            100% { transform: translate3d(0, 0, 0) scale(1); }
        }
        @keyframes hazeDrift {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(4%, -3%, 0); }
        }
        .bg-layer {
            position: absolute;
            inset: -10%;
            pointer-events: none;
            z-index: 0;
        }
        .bg-aurora {
            background:
                radial-gradient(480px 260px at 12% 22%, rgba(47, 198, 182, 0.28), transparent 62%),
                radial-gradient(560px 300px at 82% 24%, rgba(242, 179, 107, 0.24), transparent 62%),
                radial-gradient(460px 260px at 52% 80%, rgba(47, 198, 182, 0.2), transparent 64%);
            animation: auroraMove 20s ease-in-out infinite;
            filter: blur(3px);
            opacity: 0.75;
        }
        .bg-stars {
            background:
                radial-gradient(3px 3px at 12% 18%, rgba(241, 208, 138, 0.65) 0%, transparent 70%),
                radial-gradient(2px 2px at 30% 10%, rgba(200, 167, 106, 0.55) 0%, transparent 70%),
                radial-gradient(3px 3px at 58% 12%, rgba(241, 208, 138, 0.5) 0%, transparent 70%),
                radial-gradient(2px 2px at 80% 20%, rgba(200, 167, 106, 0.45) 0%, transparent 70%),
                radial-gradient(2px 2px at 20% 60%, rgba(241, 208, 138, 0.4) 0%, transparent 70%),
                radial-gradient(3px 3px at 70% 70%, rgba(200, 167, 106, 0.5) 0%, transparent 70%),
                radial-gradient(2px 2px at 90% 60%, rgba(241, 208, 138, 0.45) 0%, transparent 70%);
            opacity: 0.45;
            animation: twinkle 7s ease-in-out infinite;
        }
        .bg-orbs {
            background:
                radial-gradient(260px 260px at 16% 70%, rgba(47, 198, 182, 0.24) 0%, transparent 60%),
                radial-gradient(300px 300px at 86% 65%, rgba(242, 179, 107, 0.2) 0%, transparent 60%),
                radial-gradient(220px 220px at 55% 38%, rgba(47, 198, 182, 0.18) 0%, transparent 60%);
            filter: blur(3px);
            animation: orbFloat 10s ease-in-out infinite;
        }
        .bg-bubbles {
            background:
                radial-gradient(180px 180px at 20% 30%, rgba(47, 198, 182, 0.18) 0%, transparent 60%),
                radial-gradient(140px 140px at 70% 25%, rgba(242, 179, 107, 0.18) 0%, transparent 60%),
                radial-gradient(220px 220px at 80% 70%, rgba(47, 198, 182, 0.14) 0%, transparent 60%),
                radial-gradient(160px 160px at 30% 75%, rgba(242, 179, 107, 0.14) 0%, transparent 60%);
            filter: blur(1px);
            opacity: 0.7;
            animation: bubbleDrift 12s linear infinite;
        }
        .bg-haze {
            background:
                radial-gradient(520px 240px at 50% 90%, rgba(0, 0, 0, 0.4) 0%, transparent 70%),
                radial-gradient(620px 260px at 15% 85%, rgba(0, 0, 0, 0.33) 0%, transparent 75%),
                radial-gradient(620px 260px at 85% 88%, rgba(0, 0, 0, 0.33) 0%, transparent 75%);
            mix-blend-mode: multiply;
            animation: hazePulse 12s ease-in-out infinite;
        }
        .bg-rings {
            background:
                radial-gradient(170px 170px at 25% 25%, transparent 58%, rgba(242, 179, 107, 0.18) 60%, transparent 66%),
                radial-gradient(240px 240px at 78% 30%, transparent 60%, rgba(47, 198, 182, 0.14) 62%, transparent 66%),
                radial-gradient(260px 260px at 60% 75%, transparent 60%, rgba(242, 179, 107, 0.12) 62%, transparent 66%);
            opacity: 0.45;
            animation: ringDrift 22s linear infinite;
        }
        .bg-glow {
            background:
                radial-gradient(620px 320px at 18% 18%, rgba(47, 198, 182, 0.18) 0%, transparent 65%),
                radial-gradient(680px 360px at 82% 18%, rgba(242, 179, 107, 0.16) 0%, transparent 68%),
                radial-gradient(420px 260px at 50% 85%, rgba(47, 198, 182, 0.12) 0%, transparent 70%);
            animation: glowPulse 16s ease-in-out infinite;
        }
        .bg-grain {
            background:
                repeating-linear-gradient(120deg, rgba(255,255,255,0.03) 0 2px, rgba(0,0,0,0.06) 2px 5px);
            opacity: 0.25;
            mix-blend-mode: soft-light;
        }
        @keyframes twinkle {
            0%, 100% { opacity: 0.35; }
            50% { opacity: 0.7; }
        }
        @keyframes orbFloat {
            0% { transform: translate3d(0, 0, 0) scale(1); }
            50% { transform: translate3d(-6%, 4%, 0) scale(1.08); }
            100% { transform: translate3d(0, 0, 0) scale(1); }
        }
        @keyframes bubbleDrift {
            0% { transform: translate3d(0, 0, 0); }
            50% { transform: translate3d(6%, -4%, 0); }
            100% { transform: translate3d(0, 0, 0); }
        }
        @keyframes hazePulse {
            0%, 100% { opacity: 0.55; }
            50% { opacity: 0.85; }
        }
        @keyframes ringDrift {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(4%, -3%, 0); }
        }
        @keyframes auroraMove {
            0% { transform: translate3d(0, 0, 0) scale(1); }
            50% { transform: translate3d(3%, -2%, 0) scale(1.05); }
            100% { transform: translate3d(0, 0, 0) scale(1); }
        }
        @keyframes glowPulse {
            0%, 100% { opacity: 0.6; transform: translate3d(0,0,0) scale(1); }
            50% { opacity: 0.95; transform: translate3d(-1%, 1%, 0) scale(1.04); }
        }
        .login-card {
            position: relative;
            z-index: 1;
        }

        .login-card {
            height: auto;
            background: var(--card-bg);
            border-radius: 20px;
            padding: 35px;
            max-width: 420px;
            width: 100%;
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 10px 40px rgba(0,0,0,0.4);
            backdrop-filter: blur(10px);
        }
        .login-card::before,
        .login-card::after {
            content: "";
            position: absolute;
            inset: -2px;
            border-radius: 30px;
            pointer-events: none;
        }
        .login-card::before {
            border: 1px solid rgba(140, 225, 255, 0.55);
            box-shadow:
                0 0 18px rgba(140, 225, 255, 0.35),
                0 0 45px rgba(100, 200, 255, 0.2);
            opacity: 0.9;
        }
        .login-card::after {
            inset: 6px;
            border-radius: 22px;
            background:
                radial-gradient(200px 200px at 15% 15%, rgba(140, 225, 255, 0.15), transparent 65%),
                radial-gradient(240px 240px at 85% 10%, rgba(90, 190, 240, 0.12), transparent 70%);
            opacity: 0.8;
        }

        .login-card .logo {
            font-size: 3rem;
            color: #9fe3ff;
            margin-bottom: 20px;
        }

        .login-card h2 {
            font-family: 'Brush Script MT', cursive;
            color: #bfefff;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: bold;
            color: #d6f2ff;
        }
        
        .form-control {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: white;
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 10px rgba(59,130,246,0.3);
        }
        .select-wrap {
            position: relative;
        }
        .select-wrap .role-select {
            padding-right: 2.25rem;
            appearance: none;
        }
        .select-wrap .select-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            pointer-events: none;
        }

        .btn-login {
            background: linear-gradient(135deg, #3b82f6, #22c55e);
            border: none;
            color: white;
            font-weight: 500;
            border-radius: 10px;
        }

        .btn-login:hover {
            background-color: #0b5b5a;
        }

        .alert {
            text-align: left;
        }

        .footer-text {
            font-size: 0.9rem;
            color: #888;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="bg-layer bg-stars"></div>
<div class="bg-layer bg-orbs"></div>
<div class="bg-layer bg-haze"></div>
<div class="bg-layer bg-rings"></div>
<div class="bg-layer bg-aurora"></div>
<div class="bg-layer bg-glow"></div>
<div class="bg-layer bg-grain"></div>
<div class="bg-layer bg-bubbles"></div>

<div class="login-card">
    <!-- Icon at top -->
    <div class="logo">
        <i class="bi bi-shop"></i>
    </div>
    <h2>VTHMS</h2>

    <!-- Validation Errors -->
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <div class="mb-3 text-start">
            <label for="email" class="form-label">Username</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 text-start position-relative">
    <label for="password" class="form-label">Password</label>
    <div class="input-group">
        <input type="password" name="password" id="password" class="form-control" required>
        <span class="input-group-text bg-white border-start-0" id="togglePassword" style="cursor: pointer;">
            <i class="bi bi-eye-slash" id="eyeIcon"></i>
        </span>
    </div>
</div>

        <div class="mb-3 text-start">
            <div class="d-flex align-items-center gap-2">
                <label for="captcha" class="form-label mb-0">Solve: <span id="captcha-question">{{ $captchaQuestion ?? '' }}</span></label>
                <input type="text" name="captcha" id="captcha" class="form-control" value="{{ old('captcha') }}" required style="width:212px;">
                <button type="button" class="btn btn-outline-light btn-sm" id="captcha-refresh" aria-label="Refresh captcha">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
            </div>
            @error('captcha')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            <div class="small text-muted mt-1">Operators: +  -  *  /</div>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-login btn-lg">Login</button>
        </div>
    </form>

    <div class="footer-text">&copy; {{ date('Y') }} VTHMS Admin</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    const eyeIcon = document.querySelector('#eyeIcon');
    const captchaRefresh = document.querySelector('#captcha-refresh');
    const captchaQuestion = document.querySelector('#captcha-question');

    togglePassword.addEventListener('click', function () {
        const isHidden = password.getAttribute('type') === 'password';
        password.setAttribute('type', isHidden ? 'text' : 'password');

        // Toggle icon
        eyeIcon.classList.toggle('bi-eye', isHidden);
        eyeIcon.classList.toggle('bi-eye-slash', !isHidden);
    });

    if (captchaRefresh && captchaQuestion) {
        captchaRefresh.addEventListener('click', function () {
            fetch('{{ route('captcha.math') }}')
                .then(res => res.json())
                .then(data => {
                    captchaQuestion.textContent = data.question || '';
                });
        });
    }
</script>
</body>
</html>
