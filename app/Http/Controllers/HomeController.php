<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\TriagePatient;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * GET /
     * Render the main landing page with preloaded data frames to guarantee instant load with 0 lag.
     */
    public function index()
    {
        $hospitals = Hospital::all();
        $doctors = Doctor::with('hospital')->get();
        $appointments = Appointment::latest()->get();
        $triageQueue = TriagePatient::waiting()->get();

        // Server-side MVC execution of Graph & Alert Controllers
        $graph = app(\App\Http\Controllers\GraphController::class)->index()->getData();
        $alerts = app(\App\Http\Controllers\AlertController::class)->index()->getData();

        $totalBeds = $hospitals->sum('beds');
        $activeDoctorsCount = $doctors->count();
        $triageCount = $triageQueue->count();
        $appointmentsCount = $appointments->where('status', 'Confirmed')->count();

        return view('welcome', compact(
            'hospitals',
            'doctors',
            'appointments',
            'triageQueue',
            'graph',
            'alerts',
            'totalBeds',
            'activeDoctorsCount',
            'triageCount',
            'appointmentsCount'
        ));
    }
}
