<?php

Route::get('/', fn () => redirect()->route('login'));


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SosController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\AidNowController;
use App\Http\Controllers\MedicationController;
use App\Http\Controllers\ProfileController;



// Anggota 1: Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    // Anggota 2: AidSOS
    Route::post('/sos/trigger', [SosController::class, 'trigger'])->name('sos.trigger');
    Route::post('/sos/{signal}/cancel', [SosController::class, 'cancel'])->name('sos.cancel');

    // Anggota 3: AidConnect (Volunteer)
    Route::get('/volunteer', [VolunteerController::class, 'index'])->name('volunteer.index');
    Route::post('/volunteer/toggle', [VolunteerController::class, 'toggleAvailability'])->name('volunteer.toggle');
    Route::post('/volunteer/{signal}/accept', [VolunteerController::class, 'accept'])->name('volunteer.accept');

    // Anggota 4: AidNow (Fonnte WA API)
    Route::post('/aidnow/send-wa', [AidNowController::class, 'sendEmergencyWa'])->name('aidnow.wa');

    // Anggota 5: Reminder Obat
    Route::get('/medications', [MedicationController::class, 'index'])->name('medications.index');
    Route::post('/medications', [MedicationController::class, 'store'])->name('medications.store');
    Route::patch('/medications/{reminder}/taken', [MedicationController::class, 'markTaken'])->name('medications.taken');

    // Anggota 6: Profile
    Route::get('/settings', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/settings', [ProfileController::class, 'update'])->name('profile.update');

    });
