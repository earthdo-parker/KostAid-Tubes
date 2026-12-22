@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold text-center mb-4">Daftar Akun KosAid</h4>
                <form action="{{ url('/register') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password (min. 6 karakter)</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Peran</label>
                        <select name="role" class="form-select" required>
                            <option value="user">Pengguna / Penghuni Kos</option>
                            <option value="volunteer">Volunteer</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. HP / WA</label>
                            <input type="text" name="phone" class="form-control" placeholder="08123456789" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. WA Kontak Darurat</label>
                            <input type="text" name="emergency_contact_phone" class="form-control" placeholder="08123456789" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Gol. Darah</label>
                            <input type="text" name="blood_type" class="form-control" placeholder="O / A / B / AB">
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">No. BPJS (Opsional)</label>
                            <input type="text" name="bpjs_number" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Riwayat Penyakit / Alergi (Opsional)</label>
                        <textarea name="medical_history" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto Profil (Opsional)</label>
                        <input type="file" name="avatar" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-danger w-100">Daftar</button>
                </form>
                <p class="text-center mt-3 mb-0 small">
                    Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
