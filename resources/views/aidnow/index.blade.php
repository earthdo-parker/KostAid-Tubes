@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Notifikasi jika WA berhasil terkirim --}}
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Notifikasi jika WA gagal terkirim --}}
    @if ($errors->has('wa'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $errors->first('wa') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="fw-bold">AidNow - Kontak Darurat WhatsApp</h5>
            <p class="small text-muted">Kirim pesan darurat otomatis beserta lokasi ke kontak darurat terdaftar.</p>
            <form action="{{ route('aidnow.wa') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success w-100 fw-bold">Kirim WA Darurat (Fonnte)</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold">AidNearby - Faskes & IGD Terdekat</h5>
            <a href="https://www.google.com/maps/search/rumah+sakit+terdekat" target="_blank" class="btn btn-outline-danger w-100">
                Cari IGD / Rumah Sakit Terdekat
            </a>
        </div>
    </div>

</div>
@endsection

