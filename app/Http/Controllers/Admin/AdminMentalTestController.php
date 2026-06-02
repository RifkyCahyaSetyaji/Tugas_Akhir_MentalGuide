<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MentalTestResult;
use App\Models\MentalTest;
use Illuminate\Http\Request;

class AdminMentalTestController extends Controller
{
    public function index(Request $request)
    {
        $query = MentalTestResult::with(['user', 'test'])->latest('taken_at');

        if ($request->filled('search')) {
            $search = strtolower($request->input('search'));
            $query->whereHas('user', function($q) use ($search) {
                $q->whereRaw('LOWER(name) like ?', ['%' . $search . '%']);
            });
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->input('severity'));
        }

        if ($request->filled('category')) {
            $category = $request->input('category');
            $query->whereHas('test', function($q) use ($category) {
                $q->where('category', $category);
            });
        }

        $results = $query->paginate(10)->withQueryString();

        // Calculate stats globally
        $allResults = MentalTestResult::all();
        $totalTests = $allResults->count();
        $normalCount = $allResults->where('severity', 'Normal')->count();
        $criticalCount = $allResults->whereIn('severity', ['Berat', 'Parah'])->count();
        $avgScore = $totalTests > 0 ? round($allResults->avg('score'), 1) : 0;

        $severityDistribution = [
            'Normal' => $allResults->where('severity', 'Normal')->count(),
            'Ringan' => $allResults->where('severity', 'Ringan')->count(),
            'Sedang' => $allResults->where('severity', 'Sedang')->count(),
            'Berat'  => $allResults->where('severity', 'Berat')->count(),
            'Parah'  => $allResults->where('severity', 'Parah')->count(),
        ];

        // Format to match view expectation
        $tests = $results;
        foreach ($tests as $key => $test) {
            $test->user_name = $test->user->name ?? 'Unknown User';
            $test->category = $test->test->category ?? 'Unknown Category';
            $test->recommendation = $this->getRecommendation($test->severity);
        }

        return view('admin.mental_tests.index', compact(
            'tests',
            'totalTests',
            'normalCount',
            'criticalCount',
            'avgScore',
            'severityDistribution',
        ));
    }

    private function getRecommendation(string $severity): string
    {
        return match ($severity) {
            'Normal'  => 'Kondisi mental baik. Pertahankan gaya hidup sehat.',
            'Ringan'  => 'Ada gejala ringan. Disarankan latihan relaksasi rutin.',
            'Sedang'  => 'Perlu perhatian lebih. Konsultasi dengan psikolog dianjurkan.',
            'Berat'   => 'Gejala signifikan. Segera jadwalkan sesi dengan dokter jiwa.',
            'Parah'   => 'Kondisi kritis. Diperlukan penanganan profesional segera.',
            default   => '-',
        };
    }
}
