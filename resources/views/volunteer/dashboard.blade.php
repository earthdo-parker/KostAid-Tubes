@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Dashboard Volunteer (AidConnect)</h4>
    <form action="{{ route('volunteer.toggle') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-sm {{ $user->is_available ? 'btn-success' : 'btn-secondary' }}">
            Status: {{ $user->is_available ? 'ON (Siap Bantu)' : 'OFF' }}
        </button>
    </form>
</div>

@forelse($signals as $signal)
    <div class="card mb-3 border-danger shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fw-bold text-danger mb-1">Darurat: {{ $signal->user->name }}</h6>
                <small class="text-muted">Lokasi: <a href="{{ $signal->location_url }}" target="_blank">Buka Maps</a></small>
            </div>
            <form action="{{ route('volunteer.accept', $signal->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Terima Panggilan</button>
            </form>
        </div>
    </div>
@empty
    <div class="alert alert-info">Belum ada sinyal darurat aktif saat ini.</div>
@endforelse
@endsection
