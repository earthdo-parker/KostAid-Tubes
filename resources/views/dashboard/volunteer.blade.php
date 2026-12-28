@extends('layouts.app')

@section('content')
<div class="dashboard-wrapper">
    <header class="vol-header">
        <div class="header-top">
            <div>
                <span class="badge-sdg-teal">AidConnect • Volunteer</span>
                <h1 class="app-title"><i data-lucide="heart-handshake" class="icon-md"></i> KosAid Volunteer</h1>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-icon-header"><i data-lucide="log-out" class="icon-xs"></i></button>
            </form>
        </div>

        <!-- Tombol ON / OFF Bersedia Volunteer -->
        <div class="vol-status-card">
            <div>
                <p class="vol-status-title">Status: {{ $volunteer->is_available ? 'ON (Siap Membantu)' : 'OFF (Tidak Bersedia)' }}</p>
                <p class="vol-status-sub">{{ $volunteer->is_available ? 'Menerima sinyal AidSOS di sekitarmu.' : 'Notifikasi SOS dinonaktifkan sementara.' }}</p>
            </div>
            <form action="{{ route('volunteer.toggle') }}" method="POST">
                @csrf
                <label class="switch">
                    <input type="checkbox" onchange="this.form.submit()" {{ $volunteer->is_available ? 'checked' : '' }}>
                    <span class="slider round"></span>
                </label>
            </form>
        </div>
    </header>

    <main class="app-main">
        <h3 class="block-title">Sinyal AidSOS Masuk</h3>

        @if(!$volunteer->is_available)
            <div class="empty-state">
                <p>Status Volunteer sedang <strong>OFF</strong>. Aktifkan saklar di atas untuk menerima permintaan bantuan.</p>
            </div>
        @else
            @forelse($incomingSOS as $sos)
            <div class="incoming-sos-box">
                <div class="incoming-sos-header">
                    <strong>🚨 SINYAL AidSOS DARURAT MASUK!</strong>
                </div>
                <div class="victim-detail-box">
                    <div class="flex-between">
                        <h4 class="victim-name">{{ $sos->user->name }}</h4>
                        <span class="tag-red">{{ strtoupper($sos->status) }}</span>
                    </div>
                    <p class="victim-meta">📍 <strong>{{ $sos->user->kos_address }}</strong></p>
                    <div class="medical-summary-grid">
                        <div class="med-pill">
                            <span>Riwayat Sakit:</span>
                            <strong>{{ $sos->user->medical_history }}</strong>
                        </div>
                        <div class="med-pill">
                            <span>BPJS / Asuransi:</span>
                            <strong>{{ $sos->user->bpjs_number ?? '-' }} ({{ $sos->user->insurance_name ?? '-' }})</strong>
                        </div>
                    </div>

                    @if($sos->status === 'active')
                    <div class="vol-action-buttons">
                        <form action="{{ route('volunteer.accept', $sos->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-accept-sos" style="width:100%">✓ Terima & Meluncur</button>
                        </form>
                        <form action="{{ route('volunteer.decline', $sos->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-decline-sos" style="width:100%">Tolak</button>
                        </form>
                    </div>
                    @else
                    <div class="accepted-banner">
                        <p><strong>✓ Kamu sedang menangani AidSOS ini!</strong></p>
                        <a href="https://maps.google.com/?q={{ $sos->latitude }},{{ $sos->longitude }}" target="_blank" class="btn-nav-full">Buka Rute AidNearby</a>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="empty-state">Belum ada sinyal AidSOS darurat di sekitarmu.</div>
            @endforelse
        @endif
    </main>
</div>
@endsection
