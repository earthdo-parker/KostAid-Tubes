<?php

namespace App\Http\Controllers;

use App\Models\EmergencySignal;
use Illuminate\Support\Facades\Auth;

class VolunteerController extends Controller
{
    public function index()
    {
        $volunteer = Auth::user();
        $incomingSOS = EmergencySignal::with('user')
            ->whereIn('status', ['active', 'accepted'])
            ->latest()
            ->get();

        return view('volunteer.dashboard', compact('volunteer', 'incomingSOS'));
    }

    // Tombol ON / OFF Bersedia Volunteer
    public function toggleAvailability()
    {
        $volunteer = Auth::user();
        $volunteer->update(['is_available' => !$volunteer->is_available]);

        $status = $volunteer->is_available ? 'ON (Siap Membantu)' : 'OFF (Tidak Bersedia)';
        return back()->with('popoff', "Status Volunteer diubah menjadi: {$status}");
    }

    public function acceptSOS($id)
    {
        $sos = EmergencySignal::findOrFail($id);
        $sos->update([
            'volunteer_id' => Auth::id(),
            'status' => 'accepted',
        ]);

        return back()->with('popoff', 'Kamu menerima sinyal AidSOS! Segera menuju lokasi kos korban.');
    }

    public function declineSOS($id)
    {
        $sos = EmergencySignal::findOrFail($id);
        $sos->update(['volunteer_id' => null]);
        return back()->with('popoff', 'Sinyal AidSOS dialihkan ke volunteer terdekat lainnya.');
    }
}
