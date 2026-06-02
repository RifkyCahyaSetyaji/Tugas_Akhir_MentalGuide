<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\Admin\AdminDoctorController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminConsultationController;
use App\Http\Controllers\Admin\AdminMentalTestController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\Doctor\DoctorScheduleController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\InnerPeaceController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $user = User::where('email', $request->email)->first();

    if ($user && !Hash::check($request->password, $user->password)) {
        return back()->withErrors([
            'email' => 'Password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    if ($user && !$user->is_active) {
        return back()->withErrors([
            'email' => 'Akun Anda belum aktif atau telah dinonaktifkan oleh admin. Silakan hubungi admin.',
        ])->onlyInput('email');
    }

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
});

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8',
        'phone_number' => 'required|string|max:20',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'phone_number' => $request->phone_number,
        'role' => 'user', // Secara eksplisit jadikan akun ini sebagai 'user'
    ]);

    Auth::login($user);

    return redirect('/dashboard');
});

Route::get('/register/doctor', function () {
    return view('auth.register-doctor');
})->name('register.doctor');

Route::post('/register/doctor', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8',
        'phone_number' => 'required|string|max:20',
        'cv' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'ktp' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'str' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'sip' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'npwp_tabungan' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ]);

    // Store files
    $cvPath = $request->file('cv')->store('doctors/cv', 'public');
    $ktpPath = $request->file('ktp')->store('doctors/ktp', 'public');
    $strPath = $request->file('str')->store('doctors/str', 'public');
    $sipPath = $request->file('sip')->store('doctors/sip', 'public');
    $npwpTabunganPath = $request->file('npwp_tabungan')->store('doctors/npwp_tabungan', 'public');

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'doctor',
        'phone_number' => $request->phone_number,
        'cv_path' => $cvPath,
        'ktp_path' => $ktpPath,
        'str_path' => $strPath,
        'sip_path' => $sipPath,
        'npwp_tabungan_path' => $npwpTabunganPath,
        'is_active' => false, // Newly registered doctor must be approved by admin
    ]);

    return redirect('/login')->with('success', 'Pendaftaran berhasil! Akun Anda sedang diverifikasi oleh admin. Anda dapat login setelah diaktifkan.');
});

Route::get('/dashboard', function () {
    $latestNews = \App\Models\News::where('status', 'published')->latest()->take(3)->get();
    return view('dashboard', compact('latestNews'));
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/news', [NewsController::class, 'index'])->name('news.index');
    Route::get('/news/{id}', [NewsController::class, 'show'])->name('news.show');
    Route::get('/innerpeace', [InnerPeaceController::class, 'index'])->name('innerpeace.index');
    Route::get('/innerpeace/moodtracker', [InnerPeaceController::class, 'moodtracker'])->name('innerpeace.moodtracker');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// ===================== CONSULTATION & DOCTOR SCHEDULE ROUTES =====================
Route::middleware('auth')->group(function () {
    // User Consultation / Halodoc Booking
    Route::get('/consultation', [ConsultationController::class, 'index'])->name('consultation.index');
    Route::post('/consultation/book/{schedule}', [ConsultationController::class, 'book'])->name('consultation.book');

    // Consultation History & Ratings
    Route::get('/consultation/history', [ConsultationController::class, 'history'])->name('consultation.history');
    Route::get('/consultation/{schedule}/rating', [ConsultationController::class, 'showRatingForm'])->name('consultation.rating.form');
    Route::post('/consultation/{schedule}/rating', [ConsultationController::class, 'storeRating'])->name('consultation.rating.store');

    // Doctor Schedule Management
    Route::get('/doctor/schedules', [DoctorScheduleController::class, 'index'])->name('doctor.schedules.index');
    Route::post('/doctor/schedules', [DoctorScheduleController::class, 'store'])->name('doctor.schedules.store');
    Route::delete('/doctor/schedules/{schedule}', [DoctorScheduleController::class, 'destroy'])->name('doctor.schedules.destroy');

    // Doctor Dashboard & Navigation Features
    Route::get('/doctor/dashboard', [\App\Http\Controllers\Doctor\DoctorDashboardController::class, 'index'])->name('doctor.dashboard');
    Route::get('/doctor/consultations', [\App\Http\Controllers\Doctor\DoctorDashboardController::class, 'consultations'])->name('doctor.consultations');
    Route::put('/doctor/consultations/{schedule}/complete', [\App\Http\Controllers\Doctor\DoctorDashboardController::class, 'completeConsultation'])->name('doctor.consultations.complete');
    Route::get('/doctor/patients', [\App\Http\Controllers\Doctor\DoctorDashboardController::class, 'patients'])->name('doctor.patients');
    Route::get('/doctor/settings', [\App\Http\Controllers\Doctor\DoctorDashboardController::class, 'settings'])->name('doctor.settings');
    Route::put('/doctor/settings', [\App\Http\Controllers\Doctor\DoctorDashboardController::class, 'updateSettings'])->name('doctor.settings.update');
});

// ===================== ADMIN ROUTES =====================
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // Admin Dashboard
    Route::get('/', function () {
        $totalNews      = \App\Models\News::count();
        $totalPublished = \App\Models\News::where('status', 'published')->count();
        $totalDraft     = \App\Models\News::where('status', 'draft')->count();
        $recentNews     = \App\Models\News::latest()->take(5)->get();
        $pendingDoctors = \App\Models\User::where('role', 'doctor')->where('is_active', false)->latest()->take(5)->get();
        $totalDoctors   = \App\Models\User::where('role', 'doctor')->count();
        return view('admin.dashboard', compact('totalNews', 'totalPublished', 'totalDraft', 'recentNews', 'pendingDoctors', 'totalDoctors'));
    })->name('dashboard');

    // News CRUD
    Route::resource('news', AdminNewsController::class);

    // Doctor Management CRUD
    Route::get('/doctors', [AdminDoctorController::class, 'index'])->name('doctors.index');
    Route::get('/doctors/{doctor}', [AdminDoctorController::class, 'show'])->name('doctors.show');
    Route::patch('/doctors/{doctor}/toggle', [AdminDoctorController::class, 'toggleStatus'])->name('doctors.toggle');

    // User Management CRUD (Pop-up based)
    Route::resource('users', AdminUserController::class)->except(['create', 'show', 'edit']);
    Route::patch('/users/{user}/toggle', [AdminUserController::class, 'toggleStatus'])->name('users.toggle');

    // Admin Settings Route
    Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings');
    Route::put('/settings/profile', [AdminSettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/settings/password', [AdminSettingsController::class, 'updatePassword'])->name('settings.password');

    // Consultation Management
    Route::get('/consultations', [AdminConsultationController::class, 'index'])->name('consultations.index');
    Route::delete('/consultations/{schedule}', [AdminConsultationController::class, 'destroy'])->name('consultations.destroy');

    // Mental Test Logs
    Route::get('/mental-tests', [AdminMentalTestController::class, 'index'])->name('mental-tests.index');
});
