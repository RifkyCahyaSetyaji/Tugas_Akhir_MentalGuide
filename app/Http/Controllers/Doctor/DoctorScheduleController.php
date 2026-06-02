<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\ConsultationSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorScheduleController extends Controller
{
    /**
     * Display the doctor's schedules panel.
     */
    public function index()
    {
        $doctor = Auth::user();

        // Ensure only active doctors can access
        if ($doctor->role !== 'doctor' || !$doctor->is_active) {
            abort(403, 'Akses ditolak. Anda bukan dokter aktif.');
        }

        // Fetch schedules grouped by date
        $schedules = $doctor->schedules()
            ->with('patient')
            ->orderBy('date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();

        return view('doctor.schedules.index', compact('schedules'));
    }

    /**
     * Store a new consultation schedule slot.
     */
    public function store(Request $request)
    {
        $doctor = Auth::user();

        // Ensure only active doctors can create
        if ($doctor->role !== 'doctor' || !$doctor->is_active) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'price' => 'required|numeric|min:10000',
        ], [
            'date.after_or_equal' => 'Tanggal konsultasi harus hari ini atau hari esok.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
            'price.min' => 'Tarif konsultasi minimal Rp 10.000.',
        ]);

        // Check for duplicates/overlapping slots
        $exists = ConsultationSchedule::where('doctor_id', $doctor->id)
            ->where('date', $request->date)
            ->where('start_time', $request->start_time)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Jadwal pada jam tersebut sudah terdaftar.');
        }

        ConsultationSchedule::create([
            'doctor_id' => $doctor->id,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'price' => $request->price,
            'status' => 'available',
        ]);

        return back()->with('success', 'Jadwal konsultasi berhasil dibuka.');
    }

    /**
     * Delete an unbooked schedule slot.
     */
    public function destroy(ConsultationSchedule $schedule)
    {
        $doctor = Auth::user();

        // Ensure this slot belongs to the logged-in doctor
        if ($schedule->doctor_id !== $doctor->id) {
            abort(403, 'Tindakan tidak sah.');
        }

        // Only allow deleting available slots
        if ($schedule->status === 'booked') {
            return back()->with('error', 'Jadwal yang sudah di-booking oleh pasien tidak dapat dihapus.');
        }

        $schedule->delete();

        return back()->with('success', 'Jadwal konsultasi berhasil dihapus.');
    }
}
