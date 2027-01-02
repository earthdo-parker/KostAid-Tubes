<?php

namespace App\Http\Controllers;

use App\Models\EmergencySignal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SosController extends Controller
{
    public function trigger(Request $request)
    {
        EmergencySignal::create([
            'user_id'      => Auth::id(),
            'status'       => 'pending',
            'location_url' => $request->location_url ?? 'https://maps.google.com/?q=-7.3111,112.7289',
        ]);

        return back()->with('sos_active', 'Sinyal SOS aktif! Sirine berbunyi & mencari volunteer terdekat.');
    }

    public function cancel(EmergencySignal $signal)
    {
        $signal->update(['status' => 'cancelled']);
        return back()->with('status', 'Sinyal darurat dibatalkan.');
    }
}
