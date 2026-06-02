<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationSchedule;
use Illuminate\Http\Request;

class AdminConsultationController extends Controller
{
    /**
     * Display a listing of the consultations.
     */
    public function index(Request $request)
    {
        $query = ConsultationSchedule::with('doctor');

        // Search by doctor name
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('doctor', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Paginate slots
        $schedules = $query->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Calculate stats
        $totalSlots = ConsultationSchedule::count();
        $availableSlots = ConsultationSchedule::where('status', 'available')->count();
        $bookedSlots = ConsultationSchedule::where('status', 'booked')->count();
        $completedSlots = ConsultationSchedule::where('status', 'completed')->count();
        $totalRevenue = ConsultationSchedule::whereIn('status', ['booked', 'completed'])->sum('price');

        return view('admin.consultations.index', compact(
            'schedules',
            'totalSlots',
            'availableSlots',
            'bookedSlots',
            'completedSlots',
            'totalRevenue'
        ));
    }

    /**
     * Remove the specified consultation schedule slot.
     */
    public function destroy(ConsultationSchedule $schedule)
    {
        // Prevent deleting booked slots
        if ($schedule->status === 'booked') {
            return redirect()->route('admin.consultations.index')
                ->with('error', 'Jadwal yang sudah dibooking oleh pasien tidak dapat dihapus.');
        }

        $schedule->delete();

        return redirect()->route('admin.consultations.index')
            ->with('success', 'Slot jadwal konsultasi berhasil dihapus.');
    }
}
