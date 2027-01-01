<?php

namespace App\Http\Controllers;

use App\Models\MedicationReminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicationController extends Controller
{
    public function index()
    {
        $reminders = MedicationReminder::where('user_id', Auth::id())->get();
        return view('medications.index', ['medications' => $reminders]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'medicine_name' => 'required|string',
            'schedule_time' => 'required',
            'expired_date' => 'nullable|date',
            'prescription_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('prescription_image')) {
            $data['prescription_image'] = $request->file('prescription_image')->store('prescriptions', 'public');
        }

        $data['user_id'] = Auth::id();
        MedicationReminder::create($data);

        return back()->with('status', 'Pengingat obat ditambahkan.');
    }

    public function markTaken(MedicationReminder $reminder)
    {
        $reminder->update(['is_taken' => true]);
        return back()->with('status', 'Obat ditandai sudah diminum.');
    }
}
