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
        @auth
            <div class="d-flex align-items-center gap-3 text-white">
                <span class="small d-none d-sm-inline">Halo, {{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        @endauth
    </div>
</nav>

<main class="container pb-5">
    @yield('content')
</main>

<!-- POPUP NOTIFIKASI MELAYANG DI TENGAH -->
@if(session('success') || session('error') || $errors->any())
<div class="position-fixed top-50 start-50 translate-middle p-3" style="z-index: 1080; min-width: 300px; max-width: 90vw;" id="floatingAlert">
    <div class="toast show align-items-center text-white border-0 shadow-lg w-100 {{ session('success') ? 'bg-success' : 'bg-danger' }}" role="alert">
        <div class="d-flex p-2">
            <div class="toast-body fw-semibold text-center w-100">
                @if(session('success'))
                    {{ session('success') }}
                @elseif(session('error'))
                    {{ session('error') }}
                @else
                    {{ $errors->first() }}
                @endif
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" onclick="document.getElementById('floatingAlert').remove()"></button>
        </div>
    </div>
</div>
<script>
    setTimeout(() => {
        const el = document.getElementById('floatingAlert');
        if (el) el.remove();
    }, 3000);
</script>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
