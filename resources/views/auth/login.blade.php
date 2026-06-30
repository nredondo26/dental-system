<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('auth.login') }} - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        body {
            background: #f1f5f9;
            min-height: 100vh;
            position: relative;
        }
        body::before {
            content: '';
            position: fixed; top: 0; left: 0; right: 0;
            height: 280px;
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            z-index: 0;
        }
        .login-card {
            border-radius: 14px; border: 1px solid #e2e8f0;
            box-shadow: 0 4px 24px rgba(0,0,0,.08);
            padding: 2.5rem;
            background: #fff;
            position: relative; z-index: 1;
        }
        .brand-icon {
            width: 56px; height: 56px; border-radius: 14px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
        }
        .brand-icon i { font-size: 1.5rem; color: #fff; }
        .login-card h4 { font-weight: 800; color: #0f172a; letter-spacing: -.03em; }
        .form-label { font-size: .85rem; font-weight: 600; color: #334155; margin-bottom: .35rem; }
        .input-group-text { background: #f8fafc; border-color: #e2e8f0; color: #64748b; }
        .form-control { border-color: #e2e8f0; border-radius: 8px; font-size: .9rem; padding: .55rem .85rem; }
        .form-control:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
        .btn-primary {
            background: #2563eb; border: none; border-radius: 10px;
            padding: .7rem; font-weight: 600; font-size: .9rem;
            transition: all .15s ease;
        }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37,99,235,.3); }
        .form-check-input:checked { background-color: #2563eb; border-color: #2563eb; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height:100vh;">
    <div class="container" style="max-width: 400px;">
        <div class="login-card">
            <div class="text-center mb-4">
                <div class="brand-icon mb-3"><i class="bi bi-tooth-fill"></i></div>
                <h4>{{ config('app.name') }}</h4>
                <p class="text-muted" style="font-size:.85rem;margin:0;">{{ __('auth.login_subtitle') }}</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger d-flex align-items-center gap-2 py-2" style="border:none;border-radius:10px;font-size:.85rem;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">{{ __('auth.email') }}</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" placeholder="email@example.com" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('auth.password') }}</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" style="font-size:.85rem;color:#475569;" for="remember">{{ __('auth.remember') }}</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="small text-decoration-none" style="font-size:.82rem;color:#2563eb;">
                        {{ __('auth.forgot_password') }}
                    </a>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-box-arrow-in-right me-2"></i>{{ __('auth.login_btn') }}
                </button>
            </form>
        </div>
        <p class="text-center text-muted small mt-4" style="position:relative;z-index:1;">&copy; {{ date('Y') }} {{ config('app.name') }}. Todos los derechos reservados.</p>
    </div>
</body>
</html>
