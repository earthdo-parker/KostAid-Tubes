@extends('layouts.app')

@section('content')
<div class="mt-4">
    <!-- Header + Tombol Back -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
                ← Kembali
            </a>
            <h4 class="fw-bold mb-0">Dashboard Volunteer (AidConnect)</h4>
        </div>

        <form action="{{ route('volunteer.toggle') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm px-3 {{ $volunteer->is_available ? 'btn-success' : 'btn-secondary' }}">
                Status: {{ $volunteer->is_available ? 'ON (Siap Bantu)' : 'OFF' }}
            </button>
        </form>
    </div>

    <!-- Ringkasan Status -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Status Kamu Saat Ini</div>
                    <h5 class="fw-bold mb-0 {{ $volunteer->is_available ? 'text-success' : 'text-secondary' }}">
                        {{ $volunteer->is_available ? 'Siap Menerima Panggilan' : 'Sedang Offline' }}
                    </h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Sinyal Darurat Aktif</div>
                    <h5 class="fw-bold text-danger mb-0">{{ $incomingSOS->count() }} Panggilan</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Panduan Singkat</div>
                    <div class="small">Ubah status ke <strong>ON</strong> agar siap menerima notifikasi darurat penghuni kos sekitar.</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Sinyal Darurat -->
    <h6 class="fw-bold text-danger mb-3">Daftar Sinyal Darurat Aktif</h6>

    @forelse($incomingSOS as $signal)
        <div class="card mb-3 border-danger shadow-sm">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h6 class="fw-bold text-danger mb-1">Darurat: {{ $signal->user->name }}</h6>
                    <div class="small text-muted">
                        Gol. Darah: <strong>{{ $signal->user->blood_type ?? '-' }}</strong> |
                        Lokasi: <a href="{{ $signal->location_url }}" target="_blank">Buka Google Maps</a>
                    </div>
                </div>
                <form action="{{ route('volunteer.accept', $signal->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Terima Panggilan</button>
                </form>
            </div>
        </div>
    @empty
        <div class="alert alert-info shadow-sm border-0">
            Belum ada sinyal darurat aktif saat ini.
        </div>
    @endforelse
</div>
@endsection
