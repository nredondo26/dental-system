<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="{{ cookie('theme', 'light') }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('app.name')) - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">

    @php $clinic = app()->has('clinic') ? app('clinic') : null; @endphp

    <style>
        :root {
            --primary: {{ $clinic?->primary_color ?? '#2563eb' }};
            --primary-dark: {{ $clinic?->primary_color ? $clinic->primary_color : '#1d4ed8' }};
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --sidebar-active: #2563eb;
            --content-bg: #f1f5f9;
            --card-shadow: 0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
            --card-hover-shadow: 0 4px 12px rgba(0,0,0,.08);
        }

        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }

        body { background: var(--content-bg); }

        .sidebar {
            width: 270px; min-height: 100vh;
            background: var(--sidebar-bg);
            transition: width .2s ease;
            border-right: 1px solid rgba(255,255,255,.05);
        }
        .sidebar-brand {
            color: #fff !important; font-size: 1.1rem; font-weight: 700;
            letter-spacing: -.02em; padding: .5rem .5rem;
        }
        .sidebar .nav-section {
            font-size: .65rem; font-weight: 600; letter-spacing: .08em;
            color: rgba(255,255,255,.3); text-transform: uppercase;
            padding: 1.25rem .75rem .35rem;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.55);
            border-radius: 8px; padding: .55rem .85rem; margin-bottom: 1px;
            font-size: .875rem; font-weight: 450;
            display: flex; align-items: center; gap: .65rem;
            transition: all .15s ease;
        }
        .sidebar .nav-link i {
            width: 20px; font-size: 1rem;
            display: flex; align-items: center; justify-content: center;
        }
        .sidebar .nav-link:hover {
            background: var(--sidebar-hover); color: rgba(255,255,255,.85);
        }
        .sidebar .nav-link.active {
            background: var(--sidebar-active); color: #fff; font-weight: 500;
        }
        .sidebar .user-card {
            background: rgba(255,255,255,.04);
            border-radius: 10px; padding: .6rem .75rem;
            margin-top: auto; cursor: pointer;
            transition: background .15s ease;
            border: 1px solid rgba(255,255,255,.06);
        }
        .sidebar .user-card:hover { background: rgba(255,255,255,.08); }
        .sidebar .user-card .avatar {
            width: 34px; height: 34px; border-radius: 8px;
            background: var(--primary); flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 600; font-size: .85rem;
        }

        .content-area {
            flex: 1; overflow-x: auto;
            background: var(--content-bg);
        }
        .top-bar {
            padding: 1rem 1.75rem; background: #fff;
            border-bottom: 1px solid #e2e8f0;
        }
        .top-bar h5 {
            font-weight: 700; font-size: 1.15rem; color: #0f172a;
            letter-spacing: -.02em; margin: 0;
        }
        .page-body { padding: 1.5rem 1.75rem 3rem; }

        .card {
            border: 1px solid #e2e8f0;
            box-shadow: var(--card-shadow);
            border-radius: 10px;
            transition: box-shadow .2s ease;
        }
        .card:hover { box-shadow: var(--card-hover-shadow); }

        .table th {
            font-size: .7rem; font-weight: 600; text-transform: uppercase;
            letter-spacing: .06em; color: #64748b;
            padding: .85rem .75rem; background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .table td { padding: .7rem .75rem; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }
        .table tbody tr { transition: background .1s ease; }
        .table tbody tr:hover { background: #f8fafc; }

        .btn { font-weight: 500; border-radius: 8px; padding: .45rem 1rem; font-size: .875rem; transition: all .15s ease; }
        .btn-sm { padding: .3rem .65rem; font-size: .8rem; border-radius: 6px; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37,99,235,.25); }
        .btn-outline-primary { color: var(--primary); border-color: var(--primary); }
        .btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); }

        .badge { font-weight: 500; padding: .3em .65em; font-size: .75rem; border-radius: 6px; }
        .form-control, .form-select { border-radius: 8px; border-color: #e2e8f0; font-size: .875rem; padding: .5rem .75rem; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
        .input-group-text { border-radius: 8px 0 0 8px; border-color: #e2e8f0; background: #f8fafc; }
        .input-group > .form-control { border-radius: 0 8px 8px 0; }
        .modal-content { border: none; border-radius: 12px; box-shadow: 0 20px 60px rgba(0,0,0,.15); }
        .modal-header { border-bottom: 1px solid #f1f5f9; padding: 1.25rem 1.5rem; }
        .modal-body { padding: 1.5rem; }
        .modal-footer { border-top: 1px solid #f1f5f9; padding: 1rem 1.5rem; }
        .modal-title { font-weight: 700; font-size: 1.05rem; }

        .alert { border: none; border-radius: 10px; padding: .75rem 1rem; font-size: .875rem; }
        .pagination { gap: .2rem; }
        .page-link { border-radius: 8px !important; border: 1px solid #e2e8f0; color: #475569; font-size: .85rem; padding: .35rem .7rem; }
        .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }
        .page-item.disabled .page-link { opacity: .4; }

        [data-bs-theme="dark"] body { background: #0f172a; }
        [data-bs-theme="dark"] .top-bar { background: #1e293b; border-color: #334155; }
        [data-bs-theme="dark"] .top-bar h5 { color: #f1f5f9; }
        [data-bs-theme="dark"] .card { background: #1e293b; border-color: #334155; }
        [data-bs-theme="dark"] .card-header { background: #1e293b; border-color: #334155; }
        [data-bs-theme="dark"] .table th { background: #0f172a; color: #94a3b8; border-color: #334155; }
        [data-bs-theme="dark"] .table td { border-color: #334155; }
        [data-bs-theme="dark"] .table tbody tr:hover { background: #0f172a; }
        [data-bs-theme="dark"] .form-control, [data-bs-theme="dark"] .form-select { background: #0f172a; border-color: #334155; color: #f1f5f9; }
        [data-bs-theme="dark"] .page-link { background: #1e293b; border-color: #334155; color: #94a3b8; }
        [data-bs-theme="dark"] .modal-content { background: #1e293b; }
        [data-bs-theme="dark"] .modal-header, [data-bs-theme="dark"] .modal-footer { border-color: #334155; }
        [data-bs-theme="dark"] .alert { background: #0f172a; color: #f1f5f9; border-color: #334155; }
        [data-bs-theme="dark"] .btn-outline-secondary { color: #94a3b8; border-color: #475569; }
        [data-bs-theme="dark"] .table-warning { background: #422006; }
        [data-bs-theme="dark"] .stat-card { background: #1e293b; }

        .dark-mode-toggle { cursor: pointer; font-size: 1.1rem; padding: .25rem .5rem; border-radius: 8px; border: 1px solid #e2e8f0; background: #fff; display: flex; align-items: center; gap: .4rem; }
        [data-bs-theme="dark"] .dark-mode-toggle { background: #1e293b; border-color: #334155; color: #fbbf24; }

        .loading-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.3); z-index: 9999; display: none; align-items: center; justify-content: center; backdrop-filter: blur(2px); }
        .loading-overlay.show { display: flex; }
        .loading-spinner { width: 48px; height: 48px; border: 4px solid #e2e8f0; border-top-color: var(--primary); border-radius: 50%; animation: spin .8s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .toast-container { position: fixed; top: 1rem; right: 1rem; z-index: 9998; }

        .stat-card { border-left: 4px solid var(--primary); border-radius: 10px; }
        .badge-status-scheduled { background: #2563eb; }
        .badge-status-completed { background: #16a34a; }
        .badge-status-cancelled { background: #dc2626; }
        .badge-status-no_show { background: #64748b; }

        *::-webkit-scrollbar { width: 6px; }
        *::-webkit-scrollbar-track { background: transparent; }
        *::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        *::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        .fc { font-family: 'Inter', system-ui, sans-serif; }
        .fc .fc-toolbar-title { font-weight: 700; font-size: 1.2rem; }
        .fc .fc-button { border-radius: 8px !important; font-weight: 500; }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .offcanvas-sidebar { display: block !important; }
            .top-bar h5 { font-size: 1rem; }
            .page-body { padding: 1rem; }
        }
        @media (min-width: 769px) {
            .offcanvas-sidebar-btn { display: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="d-flex">
    {{-- OFF-CANVAS SIDEBAR (mobile) --}}
    <div class="offcanvas offcanvas-start offcanvas-sidebar d-none" tabindex="-1" id="offcanvasSidebar" aria-labelledby="offcanvasSidebarLabel" style="background:#0f172a;color:rgba(255,255,255,.8);width:280px;">
        <div class="offcanvas-header border-0 pb-0" style="border-bottom:1px solid rgba(255,255,255,.05);">
            <a href="{{ route('dashboard') }}" class="sidebar-brand d-flex align-items-center text-decoration-none">
                @if($clinic?->logo)
                    <img src="{{ asset('storage/' . $clinic->logo) }}" height="32" class="me-2 rounded" style="border-radius: 8px !important;">
                @else
                    <span style="width:32px;height:32px;border-radius:8px;background:var(--primary);display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-right:.5rem;">
                        <i class="bi bi-tooth-fill" style="color:#fff;font-size:1rem;"></i>
                    </span>
                @endif
                <span>{{ $clinic?->name ?? config('app.name') }}</span>
            </a>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-3 d-flex flex-column">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> {{ __('nav.dashboard') }}
                    </a>
                </li>
                @can('appointments.view')
                <li class="nav-item">
                    <a href="{{ route('appointments.calendar') }}" class="nav-link {{ request()->routeIs('appointments.*') && !request()->routeIs('appointments.calendar-events') ? 'active' : '' }}">
                        <i class="bi bi-calendar3"></i> {{ __('nav.appointments') }}
                    </a>
                </li>
                @endcan
                @can('patients.view')
                <li class="nav-item">
                    <a href="{{ route('patients.index') }}" class="nav-link {{ request()->routeIs('patients.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> {{ __('nav.patients') }}
                    </a>
                </li>
                @endcan
                @can('invoices.view')
                <li class="nav-item">
                    <a href="{{ route('invoices.index') }}" class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                        <i class="bi bi-receipt"></i> {{ __('nav.invoices') }}
                    </a>
                </li>
                @endcan
                @can('inventory.view')
                <li class="nav-item">
                    <a href="{{ route('admin.inventory.index') }}" class="nav-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i> {{ __('nav.inventory') }}
                    </a>
                </li>
                @endcan
                @can('admin.users')
                <div class="nav-section">{{ __('nav.admin') }}</div>
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="bi bi-person-gear"></i> {{ __('nav.users') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                        <i class="bi bi-list-check"></i> {{ __('nav.services') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.medications.index') }}" class="nav-link {{ request()->routeIs('admin.medications.*') ? 'active' : '' }}">
                        <i class="bi bi-capsule"></i> {{ __('nav.medications') }}
                    </a>
                </li>
                @endcan
                @can('reports.view')
                <li class="nav-item">
                    <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}">
                        <i class="bi bi-graph-up"></i> {{ __('nav.reports') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('reports.account-statement') }}" class="nav-link {{ request()->routeIs('reports.account-statement') ? 'active' : '' }}">
                        <i class="bi bi-wallet2"></i> {{ __('nav.account_statement') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('reports.aging') }}" class="nav-link {{ request()->routeIs('reports.aging') ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i> {{ __('nav.aging') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('reports.doctor-productivity') }}" class="nav-link {{ request()->routeIs('reports.doctor-productivity*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge"></i> {{ __('nav.doctor_productivity') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('reports.inventory-valuation') }}" class="nav-link {{ request()->routeIs('reports.inventory-valuation') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i> {{ __('nav.inventory_valuation') }}
                    </a>
                </li>
                @endcan
                @role('super-admin')
                <div class="nav-section">Sistema</div>
                <li class="nav-item">
                    <a href="{{ route('admin.clinics.index') }}" class="nav-link {{ request()->routeIs('admin.clinics.*') ? 'active' : '' }}">
                        <i class="bi bi-building"></i> {{ __('nav.clinics') }}
                    </a>
                </li>
                @endrole
            </ul>
        </div>
    </div>

    {{-- SIDEBAR --}}
    <nav class="sidebar d-flex flex-column p-3 flex-shrink-0">
        <a href="{{ route('dashboard') }}" class="sidebar-brand d-flex align-items-center mb-4 text-decoration-none">
            @if($clinic?->logo)
                <img src="{{ asset('storage/' . $clinic->logo) }}" height="32" class="me-2 rounded" style="border-radius: 8px !important;">
            @else
                <span style="width:32px;height:32px;border-radius:8px;background:var(--primary);display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-right:.5rem;">
                    <i class="bi bi-tooth-fill" style="color:#fff;font-size:1rem;"></i>
                </span>
            @endif
            <span>{{ $clinic?->name ?? config('app.name') }}</span>
        </a>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> {{ __('nav.dashboard') }}
                </a>
            </li>
            @can('appointments.view')
            <li class="nav-item">
                <a href="{{ route('appointments.calendar') }}" class="nav-link {{ request()->routeIs('appointments.*') && !request()->routeIs('appointments.calendar-events') ? 'active' : '' }}">
                    <i class="bi bi-calendar3"></i> {{ __('nav.appointments') }}
                </a>
            </li>
            @endcan
            @can('patients.view')
            <li class="nav-item">
                <a href="{{ route('patients.index') }}" class="nav-link {{ request()->routeIs('patients.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> {{ __('nav.patients') }}
                </a>
            </li>
            @endcan
            @can('invoices.view')
            <li class="nav-item">
                <a href="{{ route('invoices.index') }}" class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i> {{ __('nav.invoices') }}
                </a>
            </li>
            @endcan
            @can('inventory.view')
            <li class="nav-item">
                <a href="{{ route('admin.inventory.index') }}" class="nav-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> {{ __('nav.inventory') }}
                </a>
            </li>
            @endcan

            @can('admin.users')
            <div class="nav-section">{{ __('nav.admin') }}</div>
            <li class="nav-item">
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> {{ __('nav.users') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <i class="bi bi-list-check"></i> {{ __('nav.services') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.medications.index') }}" class="nav-link {{ request()->routeIs('admin.medications.*') ? 'active' : '' }}">
                    <i class="bi bi-capsule"></i> {{ __('nav.medications') }}
                </a>
            </li>
            @endcan

            @can('reports.view')
            <li class="nav-item">
                <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}">
                    <i class="bi bi-graph-up"></i> {{ __('nav.reports') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('reports.account-statement') }}" class="nav-link {{ request()->routeIs('reports.account-statement') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i> {{ __('nav.account_statement') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('reports.aging') }}" class="nav-link {{ request()->routeIs('reports.aging') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> {{ __('nav.aging') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('reports.doctor-productivity') }}" class="nav-link {{ request()->routeIs('reports.doctor-productivity*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i> {{ __('nav.doctor_productivity') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('reports.inventory-valuation') }}" class="nav-link {{ request()->routeIs('reports.inventory-valuation') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> {{ __('nav.inventory_valuation') }}
                </a>
            </li>
            @endcan

            @role('super-admin')
            <div class="nav-section">Sistema</div>
            <li class="nav-item">
                <a href="{{ route('admin.clinics.index') }}" class="nav-link {{ request()->routeIs('admin.clinics.*') ? 'active' : '' }}">
                    <i class="bi bi-building"></i> {{ __('nav.clinics') }}
                </a>
            </li>
            @endrole
        </ul>

        <div class="dropdown">
            <div class="user-card d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false" role="button">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <div class="flex-grow-1 min-width-0">
                    <div class="text-white small fw-medium text-truncate" style="line-height:1.2">{{ auth()->user()->name }}</div>
                    <div class="text-white-50" style="font-size:.7rem;">{{ auth()->user()->roles->first()?->name ?? '' }}</div>
                </div>
                <i class="bi bi-chevron-up text-white-50" style="font-size:.7rem;"></i>
            </div>
            <ul class="dropdown-menu dropdown-menu-dark shadow" style="border-radius:10px;border:1px solid rgba(255,255,255,.1);min-width:200px;">
                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>{{ __('nav.profile') }}</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right me-2"></i>{{ __('nav.logout') }}</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="content-area d-flex flex-column">
        <div class="top-bar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm offcanvas-sidebar-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" style="border:none;background:none;color:#0f172a;padding:0;">
                    <i class="bi bi-list" style="font-size:1.4rem;"></i>
                </button>
                <h5>@yield('page-title')</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="dark-mode-toggle" onclick="toggleDarkMode()" title="{{ __('app.toggle_dark_mode') }}">
                    <i class="bi bi-moon-fill"></i>
                </button>
                @yield('page-actions')
            </div>
        </div>

        <div class="page-body flex-grow-1">
            {{-- Alerts --}}
            @foreach (['success', 'error', 'warning', 'info'] as $type)
                @if(session($type))
                    <div class="alert alert-{{ $type === 'error' ? 'danger' : $type }} alert-dismissible fade show d-flex align-items-center gap-2" role="alert" style="margin-bottom:1.25rem;">
                        <i class="bi bi-{{ $type === 'success' ? 'check-circle-fill' : ($type === 'error' ? 'x-circle-fill' : ($type === 'warning' ? 'exclamation-triangle-fill' : 'info-circle-fill')) }} flex-shrink-0"></i>
                        <span>{{ session($type) }}</span>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            @endforeach

            @yield('content')
        </div>
    </main>
</div>

<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner"></div>
</div>

<div class="toast-container" id="toastContainer"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({ theme: 'bootstrap-5' });
    });

    function toggleDarkMode() {
        const html = document.documentElement;
        const current = html.getAttribute('data-bs-theme');
        const next = current === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-bs-theme', next);
        document.cookie = 'theme=' + next + ';path=/;max-age=' + (365*24*60*60);
    }

    document.addEventListener('click', function(e) {
        const btn = e.target.closest('[data-loading]');
        if (btn) document.getElementById('loadingOverlay').classList.add('show');
    });

    document.addEventListener('submit', function(e) {
        const form = e.target;
        if (form.querySelector('[type="submit"]')?.dataset.disable !== undefined) {
            const btn = form.querySelector('[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> {{ __("app.loading") }}';
        }
    });

    @if(session('success'))
    showToast('success', '{{ session('success') }}');
    @endif
    @if(session('error'))
    showToast('danger', '{{ session('error') }}');
    @endif

    function showToast(type, message) {
        const container = document.getElementById('toastContainer');
        const toast = document.createElement('div');
        toast.className = 'toast align-items-center text-bg-' + type + ' border-0 show';
        toast.setAttribute('role', 'alert');
        toast.innerHTML = '<div class="d-flex"><div class="toast-body">' + message + '</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>';
        container.appendChild(toast);
        setTimeout(() => { toast.remove(); }, 5000);
    }
</script>
@stack('scripts')
</body>
</html>
