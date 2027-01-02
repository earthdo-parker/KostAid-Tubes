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
    
    <div class="col-md-6 mx-auto">
    <div class="card shadow-sm border-success text-center">
        <div class="card-body">
            <h5 class="fw-bold text-success">AidNow (Kontak Darurat)</h5>
            <p class="small text-muted">Kirim pesan WA darurat langsung ke kontak terdaftar.</p>

            @php
                $rawPhone = preg_replace('/[^0-9]/', '', Auth::user()->emergency_contact_phone ?? '');
                if (str_starts_with($rawPhone, '0')) {
                    $noWa = '62' . substr($rawPhone, 1);
                } elseif (str_starts_with($rawPhone, '8')) {
                    $noWa = '62' . $rawPhone;
                } else {
                    $noWa = $rawPhone;
                }
                $pesanWa = urlencode('DARURAT! Saya ' . Auth::user()->name . ' (Gol. Darah: ' . (Auth::user()->blood_type ?? '-') . ') membutuhkan bantuan segera.');
            @endphp

            @if($noWa)
                <a href="https://wa.me/{{ $noWa }}?text={{ $pesanWa }}"
                   target="_blank" class="btn btn-success w-100">
                    Buka Chat WhatsApp Langsung
                </a>
            @else
                <a href="{{ route('profile.edit') }}" class="btn btn-outline-warning w-100">
                    Isi Nomor Kontak Darurat di Settings
                </a>
            @endif
            </div>
         </div>
    </div>
</div>
@endsection

