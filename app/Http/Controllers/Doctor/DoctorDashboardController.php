<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ConsultationSchedule;
use App\Models\User;
use Carbon\Carbon;

class DoctorDashboardController extends Controller
{
    public function index(Request $request)
    {
        $doctorId = Auth::id();

        // Get selected date or default to today
        $selectedDate = $request->query('date', Carbon::today()->toDateString());
        try {
            Carbon::parse($selectedDate);
        } catch (\Exception $e) {
            $selectedDate = Carbon::today()->toDateString();
        }

        // Total unique patients for this doctor (overall)
        $totalPatients = ConsultationSchedule::where('doctor_id', $doctorId)
            ->whereNotNull('patient_id')
            ->distinct('patient_id')
            ->count('patient_id');

        // Total consultations (booked - overall)
        $totalConsultations = ConsultationSchedule::where('doctor_id', $doctorId)
            ->whereIn('status', ['booked', 'completed'])
            ->count();

        // New patients (booked in the last 7 days)
        $newPatients = ConsultationSchedule::where('doctor_id', $doctorId)
            ->whereNotNull('patient_id')
            ->where('created_at', '>=', now()->subDays(7))
            ->distinct('patient_id')
            ->count('patient_id');

        // Mock positive reviews count
        $positiveReviews = rand(15, 30); // Dynamic dummy for now

        // Selected date's schedule overview
        $selectedDateConsultations = ConsultationSchedule::where('doctor_id', $doctorId)
            ->where('date', $selectedDate)
            ->whereIn('status', ['booked', 'completed'])
            ->count();
            
        $selectedDateAvailable = ConsultationSchedule::where('doctor_id', $doctorId)
            ->where('date', $selectedDate)
            ->where('status', 'available')
            ->count();

        // All schedules for the selected date (to display in details)
        $selectedDateSchedules = ConsultationSchedule::with('patient')
            ->where('doctor_id', $doctorId)
            ->where('date', $selectedDate)
            ->orderBy('start_time', 'asc')
            ->get();

        // Get all dates in current/next months that have schedules (to show dots in calendar)
        $scheduledDates = ConsultationSchedule::where('doctor_id', $doctorId)
            ->pluck('date')
            ->map(function($date) {
                return $date instanceof Carbon ? $date->toDateString() : Carbon::parse($date)->toDateString();
            })
            ->unique()
            ->toArray();

        return view('doctor.dashboard', compact(
            'totalPatients', 
            'totalConsultations', 
            'newPatients', 
            'positiveReviews', 
            'selectedDate',
            'selectedDateConsultations',
            'selectedDateAvailable',
            'selectedDateSchedules',
            'scheduledDates'
        ));
    }

    /**
     * Display all booked consultation sessions for the logged-in doctor.
     */
    public function consultations()
    {
        $doctor = Auth::user();
        if ($doctor->role !== 'doctor' || !$doctor->is_active) {
            abort(403, 'Akses ditolak.');
        }

        $upcomingConsultations = ConsultationSchedule::with('patient')
            ->where('doctor_id', $doctor->id)
            ->where('status', 'booked')
            ->where('date', '>=', Carbon::today()->toDateString())
            ->orderBy('date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();

        $pastConsultations = ConsultationSchedule::with('patient')
            ->where('doctor_id', $doctor->id)
            ->where(function ($query) {
                $query->where('status', 'completed')
                      ->orWhere(function ($q) {
                          $q->where('status', 'booked')
                            ->where('date', '<', Carbon::today()->toDateString());
                      });
            })
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc')
            ->get();

        return view('doctor.consultations', compact('upcomingConsultations', 'pastConsultations'));
    }

    /**
     * Mark a consultation as completed.
     */
    public function completeConsultation(Request $request, ConsultationSchedule $schedule)
    {
        $doctor = Auth::user();
        if ($doctor->role !== 'doctor' || !$doctor->is_active || $schedule->doctor_id !== $doctor->id) {
            abort(403, 'Akses ditolak.');
        }

        if ($schedule->status !== 'booked') {
            return back()->withErrors(['error' => 'Hanya sesi yang sudah dipesan (booked) yang dapat diselesaikan.']);
        }

        $schedule->status = 'completed';
        $schedule->save();

        return back()->with('success', 'Sesi konsultasi berhasil diselesaikan.');
    }

    /**
     * Display a unique list of patients who have booked consultations with this doctor.
     */
    public function patients()
    {
        $doctor = Auth::user();
        if ($doctor->role !== 'doctor' || !$doctor->is_active) {
            abort(403, 'Akses ditolak.');
        }

        // Get unique patients
        $patients = User::whereIn('id', function($query) use ($doctor) {
                $query->select('patient_id')
                    ->from('consultation_schedules')
                    ->where('doctor_id', $doctor->id)
                    ->whereNotNull('patient_id');
            })
            ->withCount(['patientSchedules as total_sessions' => function($query) use ($doctor) {
                $query->where('doctor_id', $doctor->id)->whereIn('status', ['booked', 'completed']);
            }])
            ->get();

        // Attach last session details to each patient
        foreach ($patients as $patient) {
            $patient->last_session = ConsultationSchedule::where('doctor_id', $doctor->id)
                ->where('patient_id', $patient->id)
                ->whereIn('status', ['booked', 'completed'])
                ->orderBy('date', 'desc')
                ->orderBy('start_time', 'desc')
                ->first();
        }

        return view('doctor.patients', compact('patients'));
    }

    /**
     * Display the settings/profile page for the logged-in doctor.
     */
    public function settings()
    {
        $doctor = Auth::user();
        if ($doctor->role !== 'doctor' || !$doctor->is_active) {
            abort(403, 'Akses ditolak.');
        }

        return view('doctor.settings', compact('doctor'));
    }

    /**
     * Update doctor profile details or password.
     */
    public function updateSettings(Request $request)
    {
        $doctor = Auth::user();
        if ($doctor->role !== 'doctor' || !$doctor->is_active) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ], [
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'new_password.min' => 'Password baru minimal harus 8 karakter.',
            'current_password.required_with' => 'Password saat ini harus diisi jika Anda ingin mengganti password.',
        ]);

        // Check if password change is requested
        if ($request->filled('new_password')) {
            if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $doctor->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini salah.']);
            }
            $doctor->password = \Illuminate\Support\Facades\Hash::make($request->new_password);
        }

        $doctor->name = $request->name;
        $doctor->phone_number = $request->phone_number;
        $doctor->save();

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
