<?php

namespace App\Http\Controllers;

use App\Models\TriagePatient;
use App\Http\Requests\StoreTriageRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TriageController extends Controller
{
    /**
     * GET /api/triage
     * Return all patients currently waiting in the queue, sorted by severity.
     */
    public function index(): JsonResponse
    {
        return response()->json(
            TriagePatient::waiting()->get()->map(fn($p) => [
                'id'           => $p->id,
                'patient_name' => $p->patient_name,
                'condition'    => $p->condition,
                'severity'     => $p->severity,
                'status'       => $p->status,
                'enrolled_at'  => $p->created_at->format('M d, Y H:i'),
            ])
        );
    }

    /**
     * POST /api/triage
     * Enroll a new patient into the triage queue.
     */
    public function store(StoreTriageRequest $request): JsonResponse
    {
        $patient = TriagePatient::create([
            'patient_name' => $request->patient_name,
            'condition'    => $request->condition,
            'severity'     => $request->severity,
            'status'       => 'waiting',
        ]);

        return response()->json($patient, 201);
    }

    /**
     * POST /api/triage/process
     * Admit (process) the highest-priority waiting patient.
     */
    public function process(Request $request): JsonResponse
    {
        $patient = TriagePatient::waiting()->first();

        if (! $patient) {
            return response()->json(['message' => 'No patients in queue.'], 404);
        }

        $patient->update(['status' => 'admitted']);

        return response()->json([
            'message' => "Patient \"{$patient->patient_name}\" has been admitted.",
            'patient' => $patient,
        ]);
    }

    /**
     * DELETE /api/triage/{id}
     * Remove a specific patient from the queue.
     */
    public function destroy(TriagePatient $triagePatient): JsonResponse
    {
        $triagePatient->update(['status' => 'admitted']);
        return response()->json(['message' => 'Patient admitted and removed from queue.']);
    }
}
