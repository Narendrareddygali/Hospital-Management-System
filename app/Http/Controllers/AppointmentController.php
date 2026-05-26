<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Http\Requests\StoreAppointmentRequest;
use Illuminate\Http\JsonResponse;

class AppointmentController extends Controller
{
    /**
     * GET /api/appointments
     * List all confirmed appointments.
     */
    public function index(): JsonResponse
    {
        return response()->json(
            Appointment::latest()->get()->map(fn($a) => [
                'id'              => $a->id,
                'doctor_id'       => $a->doctor_id,
                'doctor_name'     => $a->doctor_name,
                'specialization'  => $a->specialization,
                'appointment_date'=> $a->appointment_date,
                'status'          => $a->status,
            ])
        );
    }

    /**
     * POST /api/appointments
     * Book a new appointment.
     */
    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        $appointment = Appointment::create([
            'doctor_id'        => $request->doctor_id,
            'doctor_name'      => $request->doctor_name,
            'specialization'   => $request->specialization,
            'appointment_date' => $request->appointment_date,
            'status'           => $request->status ?? 'Confirmed',
        ]);

        return response()->json($appointment, 201);
    }

    /**
     * DELETE /api/appointments/{id}
     * Cancel an appointment.
     */
    public function destroy(Appointment $appointment): JsonResponse
    {
        $appointment->update(['status' => 'Cancelled']);
        return response()->json(['message' => 'Appointment cancelled successfully.']);
    }
}
