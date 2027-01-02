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
        $user = auth()->user();

        $request->validate([
            'name'                    => 'required|string|max:255',
            'email'                   => 'required|email|max:255|unique:users,email,' . $user->id,
            'blood_type'              => 'nullable|in:A,B,AB,O,A+,A-,B+,B-,AB+,AB-,O+,O-',
            'allergies'               => 'nullable|string|max:1000',
            'medical_history'         => 'nullable|string|max:1000',
            'emergency_contact_phone' => 'nullable|string|max:20',
        ]);

        $user->name            = $request->name;
        $user->email           = $request->email;
        $user->blood_type      = $request->blood_type;
        $user->allergies       = $request->allergies;
        $user->medical_history = $request->medical_history;

        $user->emergency_contact_phone = $request->emergency_contact_phone
            ? preg_replace('/[^0-9]/', '', $request->emergency_contact_phone)
            : null;

        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Data diri berhasil diperbarui!');
    }
}
