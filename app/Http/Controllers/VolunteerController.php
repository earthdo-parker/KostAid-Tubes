<?php

namespace App\Http\Controllers;

use App\Models\EmergencySignal;
use Illuminate\Support\Facades\Auth;

class VolunteerController extends Controller
{
    public function index()
{
    $volunteer = auth()->user();
    $incomingSOS = EmergencySignal::where('status', 'pending')->get(); // sesuaikan dengan query yang sudah ada

    return view('volunteer.dashboard', compact('volunteer', 'incomingSOS'));
}

    public function toggle()
{
    $user = auth()->user();
    $user->is_available = !$user->is_available;
    $user->save();

    $statusText = $user->is_available ? 'ON (Siap Membantu)' : 'OFF (Tidak Aktif)';
    return back()->with('success', 'Status ketersediaan diperbarui menjadi: ' . $statusText);
}

    public function accept($id)
{
    $signal = EmergencySignal::findOrFail($id);
    $signal->status = 'accepted';
    $signal->volunteer_id = auth()->id(); // hapus baris ini jika kolom volunteer_id tidak ada di tabel emergency_signals
    $signal->save();

    return back()->with('success', 'Panggilan darurat berhasil diterima! Segera menuju lokasi.');
}

    public function toggleAvailability()
{
    $user = auth()->user();
    $user->is_available = ! $user->is_available;
    $user->save();

    $status = $user->is_available ? 'ON (Siap Bantu)' : 'OFF';
    return back()->with('success', "Status ketersediaan berhasil diubah menjadi {$status}.");
}

}

