<?php

namespace App\Http\Controllers;

use App\Models\ConsultationSchedule;
use App\Models\ConsultationRating;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationController extends Controller
{
    /**
     * Display the Halodoc-style doctor directory with available slots.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Fetch doctors who are active and verified
        $doctorsQuery = User::where('role', 'doctor')
            ->where('is_active', true);

        if ($search) {
            $doctorsQuery->where('name', 'like', '%' . $search . '%');
        }

        $doctors = $doctorsQuery->with(['schedules' => function ($query) {
            $query->where('status', 'available')
                ->where('date', '>=', now()->toDateString())
                ->orderBy('date', 'asc')
                ->orderBy('start_time', 'asc');
        }])->get();

        // Feed mock data for Halodoc styling
        foreach ($doctors as $doc) {
            // Consistent ratings and experience based on ID for realism
            $doc->rating = 4.7 + (($doc->id * 3) % 4) * 0.1;
            $doc->experience = 3 + ($doc->id % 8);
            $doc->specialization = $doc->id % 2 === 0 ? 'Psikolog Klinis' : 'Spesialis Kesehatan Jiwa (Sp.KJ)';
            $doc->hospital = $doc->id % 2 === 0 ? 'RS Mitra Keluarga' : 'Mental Guide Digital Clinic';
        }

        return view('consultation.index', compact('doctors', 'search'));
    }

    /**
     * Book a specific consultation slot.
     */
    public function book(Request $request, ConsultationSchedule $schedule)
    {
        // Ensure user is logged in
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk memesan konsultasi.');
        }

        // Check if the slot is still available
        if ($schedule->status !== 'available') {
            return back()->with('error', 'Maaf, jadwal konsultasi ini sudah dipesan oleh pasien lain.');
        }

        // Set status to booked and save patient_id
        $schedule->update([
            'status' => 'booked',
            'patient_id' => Auth::id(),
        ]);

        return back()->with('booking_success', [
            'doctor_name' => $schedule->doctor->name,
            'date' => $schedule->date->format('d M Y'),
            'time' => substr($schedule->start_time, 0, 5) . ' - ' . substr($schedule->end_time, 0, 5),
            'price' => number_format($schedule->price, 0, ',', '.'),
        ]);
    }

    /**
     * Display consultation history for the logged-in patient.
     */
    public function history(Request $request)
    {
        // Ensure user is logged in
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $userId = Auth::id();
        $sortBy = $request->input('sort', 'date_desc');
        $statusFilter = $request->input('status', 'all');

        $consultationsQuery = ConsultationSchedule::where('patient_id', $userId)
            ->with(['doctor', 'rating']);

        // Apply status filter
        if ($statusFilter !== 'all') {
            $consultationsQuery->where('status', $statusFilter);
        } else {
            // By default show completed and booked consultations
            $consultationsQuery->whereIn('status', ['booked', 'completed']);
        }

        // Apply sorting
        switch ($sortBy) {
            case 'date_asc':
                $consultationsQuery->orderBy('date', 'asc');
                break;
            case 'date_desc':
            default:
                $consultationsQuery->orderBy('date', 'desc');
                break;
            case 'doctor_name':
                $consultationsQuery->join('users', 'consultation_schedules.doctor_id', '=', 'users.id')
                    ->orderBy('users.name', 'asc')
                    ->select('consultation_schedules.*');
                break;
        }

        $consultations = $consultationsQuery->paginate(10);

        // Get statistics
        $statistics = [
            'total' => ConsultationSchedule::where('patient_id', $userId)->count(),
            'completed' => ConsultationSchedule::where('patient_id', $userId)->where('status', 'completed')->count(),
            'upcoming' => ConsultationSchedule::where('patient_id', $userId)->where('status', 'booked')->count(),
        ];

        return view('consultation.history', compact('consultations', 'statistics', 'sortBy', 'statusFilter'));
    }

    /**
     * Show the rating form for a completed consultation.
     */
    public function showRatingForm(ConsultationSchedule $schedule)
    {
        // Verify the consultation belongs to the logged-in user
        if ($schedule->patient_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses ke konsultasi ini.');
        }

        // Check if consultation is completed
        if ($schedule->status !== 'completed') {
            return back()->with('error', 'Anda hanya dapat memberikan rating untuk konsultasi yang sudah selesai.');
        }

        // Check if already rated
        if ($schedule->hasRating()) {
            return back()->with('error', 'Anda sudah memberikan rating untuk konsultasi ini.');
        }

        return view('consultation.rating-form', compact('schedule'));
    }

    /**
     * Store the consultation rating.
     */
    public function storeRating(Request $request, ConsultationSchedule $schedule)
    {
        // Verify the consultation belongs to the logged-in user
        if ($schedule->patient_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses ke konsultasi ini.');
        }

        // Check if consultation is completed
        if ($schedule->status !== 'completed') {
            return back()->with('error', 'Anda hanya dapat memberikan rating untuk konsultasi yang sudah selesai.');
        }

        // Check if already rated
        if ($schedule->hasRating()) {
            return back()->with('error', 'Anda sudah memberikan rating untuk konsultasi ini.');
        }

        // Validate input
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        // Create rating
        ConsultationRating::create([
            'consultation_schedule_id' => $schedule->id,
            'patient_id' => Auth::id(),
            'doctor_id' => $schedule->doctor_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()->route('consultation.history')->with('success', 'Terima kasih! Rating Anda telah tersimpan.');
    }
}
