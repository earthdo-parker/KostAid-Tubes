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

    public function toggleAvailability()
    {
        $user = Auth::user();
        $user->update(['is_available' => !$user->is_available]);
        return back()->with('status', 'Status ketersediaan diperbarui.');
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
