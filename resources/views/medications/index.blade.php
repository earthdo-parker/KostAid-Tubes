@extends('layouts.app')

@section('content')
    <div class="mt-4">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
                ← Kembali
            </a>
            <h4 class="fw-bold mb-0">QuickAid & Reminder Obat</h4>
        </div>

        <!-- Form Tambah Obat -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Tambah Jadwal Obat Baru</h6>
                <form action="{{ route('medications.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Nama Obat</label>
                            <input type="text" name="medicine_name" class="form-control"
                                placeholder="Contoh: Paracetamol" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Jam Minum</label>
                            <input type="time" name="schedule_time" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Tanggal Expired Obat</label>
                            <input type="date" name="expired_date" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Foto Resep/Obat</label>
                            <input type="file" name="prescription_image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Daftar Obat -->
        <div class="card shadow-sm border-0">
            <div class="list-group list-group-flush">
                @forelse($medications as $med)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3"
                        @if (!$med->is_taken) data-reminder-time="{{ $med->schedule_time }}" @endif
                        data-med-name="{{ $med->medicine_name }}">
                        <div>
                            <h6 class="fw-bold mb-1">{{ $med->medicine_name }} — {{ $med->schedule_time }}</h6>
                            <small class="text-muted">Expired Obat: {{ $med->expired_date ?? '-' }}</small>
                        </div>

                        @if ($med->is_taken)
                            <span class="badge bg-success px-3 py-2">Selesai</span>
                        @else
                            <form action="{{ route('medications.taken', $med->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-primary btn-sm">
                                    Tandai Sudah Diminum
                                </button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="list-group-item text-muted text-center py-4">
                        Belum ada jadwal obat yang ditambahkan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        if ("Notification" in window && Notification.permission === "default") {
            Notification.requestPermission();
        }

        function cekJadwalObat() {
            const now = new Date();
            const jam = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');

            document.querySelectorAll('[data-reminder-time]').forEach(function (el) {
                if (el.dataset.reminderTime.slice(0, 5) !== jam || el.dataset.notified) return;
                el.dataset.notified = 'true';
                const pesan = 'Segera minum obat: ' + el.dataset.medName;

                if ("Notification" in window && Notification.permission === "granted") {
                    new Notification('Waktunya Minum Obat!', { body: pesan });
                } else {
                    alert(pesan);
                }
            });
        }

        cekJadwalObat();
        setInterval(cekJadwalObat, 10000);
    </script>
@endsection
