<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KosAid - Saat Darurat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">KosAid</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            @auth
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('volunteer.*') ? 'active fw-semibold' : '' }}" href="{{ route('volunteer.index') }}">Volunteer</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('medications.*') ? 'active fw-semibold' : '' }}" href="{{ route('medications.index') }}">Obat</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <span class="text-white small me-2 d-none d-lg-inline">Halo, {{ Auth::user()->name }}</span>
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-light btn-sm">Settings</a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm text-danger fw-semibold">Logout</button>
                    </form>
                </div>
            @endauth
        </div>
    </div>
</nav>

@if(session('success'))
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055; margin-top: 60px;">
        <div class="alert alert-success alert-dismissible fade show shadow mb-0" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055; margin-top: 60px;">
        <div class="alert alert-danger alert-dismissible fade show shadow mb-0" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

<main class="container pb-5">
    @yield('content')
</main>

@if(session('success') || session('error') || $errors->any())

<script>
    setTimeout(() => {
        const el = document.getElementById('floatingAlert');
        if (el) el.remove();
    }, 3000);
</script>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    setTimeout(function () {
        document.querySelectorAll('.position-fixed .alert').forEach(function (alertEl) {
            let bsAlert = new bootstrap.Alert(alertEl);
            bsAlert.close();
        });
    }, 3000); // otomatis hilang setelah 3 detik (3000 ms)
</script>

</body>
</html>
