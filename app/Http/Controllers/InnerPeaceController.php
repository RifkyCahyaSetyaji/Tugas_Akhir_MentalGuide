<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\MentalTest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InnerPeaceController extends Controller
{
    /**
     * Display the InnerPeace feature page for users.
     */
    public function index()
    {
        // Fetch published modules
        $modules = Module::published()->take(3)->get();

        // Fetch published mental tests
        $mentalTests = MentalTest::published()->take(6)->get();

        return view('innerpeace.index', compact('modules', 'mentalTests'));
    }

    /**
     * Display the interactive AI MoodTracker/Mental Detector page.
     */
    public function moodtracker()
    {
        return view('innerpeace.moodtracker');
    }
}
