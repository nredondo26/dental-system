<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        body { background: #f8fafc; }
        .navbar { background: #0f172a !important; box-shadow: 0 1px 3px rgba(0,0,0,.1); padding: .75rem 0; }
        .navbar-brand { font-weight: 700; font-size: 1.15rem; letter-spacing: -.02em; }
        .navbar .nav-link { font-weight: 500; font-size: .875rem; padding: .5rem 1rem !important; border-radius: 8px; margin: 0 .15rem; }
        .navbar .nav-link:hover, .navbar .nav-link.active { background: rgba(255,255,255,.1); }
        .navbar .btn-link.nav-link:hover { background: rgba(255,255,255,.1) !important; }
        .card { border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.04); }
        .btn { font-weight: 500; border-radius: 8px; font-size: .875rem; }
        .btn-primary { background: #2563eb; border: none; }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37,99,235,.25); }
        .badge { font-weight: 500; border-radius: 6px; padding: .3em .65em; font-size: .75rem; }
        .alert { border: none; border-radius: 10px; font-size: .875rem; }
        .table th { font-size: .7rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: #64748b; background: #f8fafc; }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('portal.dashboard') }}">
                <span style="width:32px;height:32px;border-radius:8px;background:#2563eb;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-tooth-fill" style="color:#fff;font-size:1rem;"></i>
                </span>
                {{ config('app.name') }}
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#portalNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="portalNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('portal.dashboard') ? 'active' : '' }}"
                           href="{{ route('portal.dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>{{ __('portal.dashboard') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('portal.appointments') ? 'active' : '' }}"
                           href="{{ route('portal.appointments') }}">
                            <i class="bi bi-calendar3 me-1"></i>{{ __('portal.my_appointments') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('portal.book') ? 'active' : '' }}"
                           href="{{ route('portal.book') }}">
                            <i class="bi bi-plus-circle me-1"></i>{{ __('portal.book_appointment') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('portal.profile') ? 'active' : '' }}"
                           href="{{ route('portal.profile') }}">
                            <i class="bi bi-person me-1"></i>{{ __('portal.my_data') }}
                        </a>
                    </li>
                    <li class="nav-item ms-1">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button class="nav-link btn btn-link text-white-50 text-decoration-none" style="border:1px solid rgba(255,255,255,.15);padding:.35rem .85rem !important;border-radius:8px;">
                                <i class="bi bi-box-arrow-right me-1"></i>{{ __('portal.logout') }}
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4" style="max-width: 960px;">
        @foreach (['success', 'error', 'warning', 'info'] as $type)
            @if(session($type))
                <div class="alert alert-{{ $type === 'error' ? 'danger' : $type }} alert-dismissible fade show d-flex align-items-center gap-2">
                    <i class="bi bi-{{ $type === 'success' ? 'check-circle-fill' : ($type === 'error' ? 'x-circle-fill' : ($type === 'warning' ? 'exclamation-triangle-fill' : 'info-circle-fill')) }} flex-shrink-0"></i>
                    <span>{{ session($type) }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
        @endforeach

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
