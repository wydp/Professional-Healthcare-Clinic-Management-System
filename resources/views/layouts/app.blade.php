<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Healthcare CMS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { display: flex; min-height: 100vh; }
        #sidebar { width: 250px; min-height: 100vh; background: #1a3c5e; color: white; flex-shrink: 0; }
        #sidebar a { color: #ccd9e8; text-decoration: none; display: block; padding: 10px 20px; }
        #sidebar a:hover, #sidebar a.active { background: #2563eb; color: white; }
        #sidebar .brand { padding: 20px; font-size: 1.1rem; font-weight: bold; border-bottom: 1px solid #2d4f72; }
        #main { flex: 1; padding: 20px; background: #f8fafc; }
        .nav-section { padding: 10px 20px 5px; font-size: 0.75rem; text-transform: uppercase; color: #7fa3c0; }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div id="sidebar">
    <div class="brand"><i class="bi bi-heart-pulse me-2"></i>HealthCMS</div>
    <div class="mt-3">
        <div class="nav-section">Main</div>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        <div class="nav-section mt-2">Records</div>
        <a href="{{ route('patients.index') }}" class="{{ request()->routeIs('patients.*') ? 'active' : '' }}">
            <i class="bi bi-people me-2"></i> Patients
        </a>
        <a href="{{ route('doctors.index') }}" class="{{ request()->routeIs('doctors.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge me-2"></i> Doctors
        </a>

        <div class="nav-section mt-2">Operations</div>
        <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check me-2"></i> Appointments
        </a>
        <a href="{{ route('billing.index') }}" class="{{ request()->routeIs('billing.*') ? 'active' : '' }}">
            <i class="bi bi-receipt me-2"></i> Billing
        </a>

        <div class="mt-4 p-3 border-top border-secondary">
            <small class="text-muted">Logged in as: {{ auth()->user()->name }}</small>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light w-100">Logout</button>
            </form>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div id="main">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-x-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>