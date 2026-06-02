<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminDoctorController extends Controller
{
    /**
     * Display a listing of doctors.
     */
    public function index()
    {
        $doctors = User::where('role', 'doctor')
            ->latest()
            ->paginate(10);

        $totalDoctors = User::where('role', 'doctor')->count();
        $activeDoctors = User::where('role', 'doctor')->where('is_active', true)->count();
        $pendingDoctors = User::where('role', 'doctor')->where('is_active', false)->count();

        return view('admin.doctors.index', compact('doctors', 'totalDoctors', 'activeDoctors', 'pendingDoctors'));
    }

    /**
     * Display the specified doctor's details and files.
     */
    public function show(User $doctor)
    {
        if ($doctor->role !== 'doctor') {
            abort(404);
        }

        return view('admin.doctors.show', compact('doctor'));
    }

    /**
     * Toggle the active/inactive status of a doctor.
     */
    public function toggleStatus(User $doctor)
    {
        if ($doctor->role !== 'doctor') {
            return back()->with('error', 'User ini bukan seorang dokter.');
        }

        $doctor->is_active = !$doctor->is_active;
        $doctor->save();

        $statusText = $doctor->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Dokter {$doctor->name} berhasil {$statusText}.");
    }
}
