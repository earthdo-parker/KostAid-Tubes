<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AidNowController extends Controller
{
    public function sendEmergencyWa(Request $request)
    {
        $user = Auth::user();
        $target = $user->emergency_contact_phone;
        $message = "DARURAT KosAid! {$user->name} membutuhkan bantuan segera.\n"
                    . "Riwayat sakit: " . ($user->medical_history ?? '-') . "\n"
                    . "Gol. Darah: " . ($user->blood_type ?? '-') . "\n"
                    . "Lokasi: " . ($user->location_url ?? 'https://maps.google.com/?q=-7.3111,112.7289');

        $response = Http::withHeaders([
            'Authorization' => env('FONNTE_TOKEN'),
        ])->post('https://api.fonnte.com/send', [
            'target' => $target,
            'message' => $message,
        ]);

        if ($response->successful()) {
            return back()->with('status', 'Pesan WhatsApp darurat berhasil dikirim!');
        }

        return back()->withErrors(['wa' => 'Gagal mengirim pesan WhatsApp. Pastikan FONNTE_TOKEN di .env sudah diisi.']);
    }
}
