<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartProp AI - Admin Dashboard</title>
    {{-- <link href="https://jsdelivr.net" rel="stylesheet"> --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('admin.properties.index') }}">
                SmartProp AI
            </a>
            <div class="navbar-nav ms-auto">
                {{-- <a class="nav-link active" href="{{ route('properties.index') }}">Properties</a>
                <a class="nav-link" href="{{ route('admin.properties.create') }}">+ Add Property</a> --}}

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}" href="{{ route('admin.properties.index') }}">Properties</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.leads.*') ? 'active' : '' }}" href="{{ route('admin.leads.index') }}">AI Leads</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}" href="{{ route('admin.appointments.index') }}">Appointments</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-warning" href="{{ route('home') }}" target="_blank">Live Website &nearr;</a>
                </li>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    {{-- <script src="https://jsdelivr.net"></script> --}}
</body>
</html>
<script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

</script>


