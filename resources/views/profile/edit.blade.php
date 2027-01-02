@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 600px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Settings & Edit Data Diri</h4>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Golongan Darah</label>
                    <select name="blood_type" class="form-select">
                        <option value="">-- Pilih Golongan Darah --</option>
                        @foreach(['A', 'B', 'AB', 'O', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bt)
                            <option value="{{ $bt }}" {{ old('blood_type', $user->blood_type) == $bt ? 'selected' : '' }}>
                                {{ $bt }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alergi</label>
                    <textarea name="allergies" class="form-control" rows="2"
                              placeholder="Contoh: Alergi debu, seafood, penisilin (kosongkan jika tidak ada)">{{ old('allergies', $user->allergies) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Riwayat Penyakit</label>
                    <textarea name="medical_history" class="form-control" rows="3"
                              placeholder="Contoh: Asma, maag, hipertensi (kosongkan jika tidak ada)">{{ old('medical_history', $user->medical_history) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nomor Kontak Darurat (WA)</label>
                    <input type="text" name="emergency_contact_phone" class="form-control"
                           value="{{ old('emergency_contact_phone', $user->emergency_contact_phone) }}"
                           placeholder="Contoh: 6281234567890">
                    <div class="form-text">Gunakan awalan 62 tanpa tanda + atau spasi.</div>
                </div>

                <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
