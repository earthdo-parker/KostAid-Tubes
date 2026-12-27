@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                @if(Auth::user()->avatar_path)
                    <img src="{{ asset('storage/' . Auth::user()->avatar_path) }}" alt="Avatar" class="rounded-circle" width="60" height="60" style="object-fit: cover;">
                @endif
                <div>
                    <h4 class="fw-bold mb-1">Selamat datang, {{ Auth::user()->name }}</h4>
                    <p class="text-muted mb-0 small">
                        Peran: <strong>{{ ucfirst(Auth::user()->role) }}</strong> |
                        Gol. Darah: <strong>{{ Auth::user()->blood_type ?? '-' }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Darurat AidSOS (Anggota 2) -->
<div class="col-12">
    <div class="card shadow-sm border-danger text-center p-4">
        @include('components.aidsos')
    </div>
</div>


    <!-- Menu ke Fitur-Fitur Tim -->
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-bold text-danger">AidConnect (Volunteer)</h5>
                <p class="small text-muted">Pantau dan terima sinyal darurat dari pengguna sekitar.</p>
                <a href="{{ route('volunteer.index') }}" class="btn btn-outline-danger w-100">Buka Dashboard Volunteer</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-bold text-success">AidNow (Kontak Darurat)</h5>
                <p class="small text-muted">Kirim pesan WA darurat otomatis via Fonnte ke kontak terdaftar.</p>
                <form action="{{ route('aidnow.wa') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success w-100">Kirim WA Darurat</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-bold text-primary">QuickAid & Reminder Obat</h5>
                <p class="small text-muted">Kelola jadwal minum obat dan simpan foto resep.</p>
                <a href="{{ route('medications.index') }}" class="btn btn-outline-primary w-100">Buka Reminder Obat</a>
            </div>
        </div>
    </div>
</div>
@endsection
