<?php

namespace App\Http\Controllers;

use App\Models\EmergencySignal;
use Illuminate\Support\Facades\Auth;

class VolunteerController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $signals = EmergencySignal::with('user')
            ->where('status', 'active')
            ->latest()
            ->get();

        return view('volunteer.dashboard', compact('user', 'signals'));
    }

    public function toggle()
{
    $user = auth()->user();
    $user->is_available = !$user->is_available;
    $user->save();

    $statusText = $user->is_available ? 'ON (Siap Membantu)' : 'OFF (Tidak Aktif)';
    return back()->with('success', 'Status ketersediaan diperbarui menjadi: ' . $statusText);
}

    public function accept(EmergencySignal $signal)
    {
        $signal->update([
            'volunteer_id' => Auth::id(),
            'status' => 'accepted',
        ]);
        return back()->with('status', 'Kamu menerima panggilan darurat ini!');
    }
}
