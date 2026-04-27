<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --green-500: #22c55e;
            --green-600: #16a34a;
            --green-700: #15803d;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 40%, #6ee7b7 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        body::before, body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.45;
            pointer-events: none;
        }
        body::before {
            width: 380px; height: 380px;
            background: radial-gradient(circle, #86efac, #4ade80);
            top: -80px; left: -80px;
        }
        body::after {
            width: 300px; height: 300px;
            background: radial-gradient(circle, #bbf7d0, #34d399);
            bottom: -60px; right: -60px;
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.30);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.55);
            border-radius: 20px;
            padding: 36px 32px;
            box-shadow:
                0 8px 32px rgba(16, 185, 89, 0.15),
                0 2px 8px rgba(0,0,0,0.06),
                inset 0 1px 0 rgba(255,255,255,0.7);
            position: relative;
            z-index: 1;
            animation: slideUp .5s cubic-bezier(.22,1,.36,1) both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .brand-icon {
            width: 54px; height: 54px;
            background: linear-gradient(135deg, var(--green-500), var(--green-700));
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 18px;
            box-shadow: 0 4px 16px rgba(22,163,74,.35);
        }
        .brand-icon i { font-size: 1.5rem; color: #fff; }

        .auth-card h5 {
            font-size: 1.35rem;
            font-weight: 600;
            color: var(--green-700);
            margin-bottom: 4px;
            letter-spacing: -.3px;
        }
        .auth-card .subtitle {
            font-size: .85rem;
            color: #4b7a5a;
            margin-bottom: 24px;
        }

        .input-wrapper {
            position: relative;
            margin-bottom: 14px;
        }
        .input-wrapper .icon {
            position: absolute;
            left: 13px; top: 50%;
            transform: translateY(-50%);
            color: var(--green-600);
            font-size: 1rem;
            pointer-events: none;
            z-index: 2;
        }
        .input-wrapper input.form-control {
            padding: 11px 14px 11px 38px;
            font-size: .95rem;
            font-family: 'DM Sans', sans-serif;
            border-radius: 10px;
            border: 1.5px solid rgba(255,255,255,0.6);
            background: rgba(255,255,255,0.45);
            color: #1a3a25;
            transition: border-color .2s, background .2s, box-shadow .2s;
            width: 100%;
        }
        .input-wrapper input.form-control::placeholder { color: #6b9e7a; }
        .input-wrapper input.form-control:focus {
            outline: none;
            border-color: var(--green-500);
            background: rgba(255,255,255,0.65);
            box-shadow: 0 0 0 3px rgba(74,222,128,.22);
        }

        .forgot-link {
            display: block;
            text-align: right;
            font-size: .78rem;
            color: var(--green-700);
            font-weight: 500;
            text-decoration: none;
            margin-top: -8px;
            margin-bottom: 16px;
            transition: color .2s;
        }
        .forgot-link:hover { color: var(--green-500); }

        .btn-login {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: .98rem;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(135deg, var(--green-500), var(--green-700));
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(22,163,74,.35);
            transition: transform .15s, box-shadow .15s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(22,163,74,.45);
        }
        .btn-login:active { transform: translateY(0); }

        .alert-danger {
            background: rgba(254,226,226,0.6);
            border: 1px solid rgba(252,165,165,0.5);
            border-radius: 10px;
            color: #991b1b;
            font-size: .83rem;
            padding: 10px 14px;
            margin-top: 14px;
        }
        .alert-danger ul {
            margin: 0; padding-left: 16px;
        }

        .auth-footer {
            text-align: center;
            margin-top: 18px;
            font-size: .84rem;
            color: #4b7a5a;
        }
        .auth-footer a {
            color: var(--green-700);
            font-weight: 600;
            text-decoration: none;
            transition: color .2s;
        }
        .auth-footer a:hover { color: var(--green-500); }

        .divider {
            display: flex; align-items: center; gap: 10px;
            margin: 20px 0 16px;
            color: #6b9e7a; font-size: .78rem;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1;
            height: 1px; background: rgba(255,255,255,0.55);
        }
    </style>
</head>
<body>

<div class="auth-card">

    <div class="brand-icon">
        <i class="bi bi-shield-lock-fill"></i>
    </div>
    <h5 class="text-center">Welcome Back</h5>
    <p class="subtitle text-center">Login to your account</p>

    <form method="POST" action="{{ url('/') }}">
        @csrf

        <div class="input-wrapper">
            <i class="bi bi-envelope icon"></i>
            <input type="email" name="email" id="email" class="form-control" placeholder="Email Address" required>
        </div>

        <div class="input-wrapper">
            <i class="bi bi-lock icon"></i>
            <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
        </div>

        

        <button type="submit" class="btn-login">
            <i class="bi bi-box-arrow-in-right"></i> Login
        </button>
    </form>

    @if ($errors->any())
        <div class="alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="divider">or</div>

    <div class="auth-footer">
        Don't have an account? <a href="{{ route('register') }}">Create one</a>
    </div>

</div>

</body>
</html>