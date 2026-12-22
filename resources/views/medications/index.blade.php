@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-3">QuickAid & Reminder Obat</h4>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('medications.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="medicine_name" class="form-control" placeholder="Nama Obat" required>
                </div>
                <div class="col-md-2">
                    <input type="time" name="schedule_time" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <input type="date" name="expired_date" class="form-control" title="Tanggal Kedaluwarsa">
                </div>
                <div class="col-md-3">
                    <input type="file" name="prescription_image" class="form-control" accept="image/*">
                </div>
            </div>
            <button type="submit" class="btn btn-danger mt-3">Tambah Pengingat</button>
        </form>
    </div>
</div>

<div class="list-group shadow-sm">
    @forelse($reminders as $item)
        <div class="list-group-item d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fw-bold mb-0">{{ $item->medicine_name }} — {{ $item->schedule_time }}</h6>
                <small class="text-muted">Exp: {{ $item->expired_date ?? '-' }}</small>
                @if($item->prescription_image)
                    <div><a href="{{ asset('storage/' . $item->prescription_image) }}" target="_blank" class="small">Lihat Foto Resep</a></div>
                @endif
            </div>
            @if(!$item->is_taken)
                <form action="{{ route('medications.taken', $item->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-success">Sudah Diminum</button>
                </form>
            @else
                <span class="badge bg-success">Selesai</span>
            @endif
        </div>
    @empty
        <div class="list-group-item text-muted">Belum ada jadwal obat.</div>
    @endforelse
</div>
@endsection
