<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'blood_type' => 'nullable|in:A,B,AB,O,A+,A-,B+,B-,AB+,AB-,O+,O-',
            'emergency_contact_phone' => 'nullable|string|max:20',
        ]);

        $user = auth()->user();
        $user->name = $request->name;
        $user->blood_type = $request->blood_type;
        $user->emergency_contact_phone = $request->emergency_contact_phone
            ? preg_replace('/[^0-9]/', '', $request->emergency_contact_phone)
            : null;
        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Data diri berhasil diperbarui!');
    }
}
