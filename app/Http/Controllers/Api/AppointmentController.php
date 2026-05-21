<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointment::with(['doctor', 'specialty'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->get();

        return response()->json([
            'data' => $appointments,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id'],
            'specialty_id' => ['required', 'exists:specialties,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required'],
            'patient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['user_id'] = $request->user()->id;
        $data['status'] = 'pending';

        $appointment = Appointment::create($data);
        $appointment->load(['doctor', 'specialty']);

        return response()->json([
            'message' => 'Appointment booked successfully.',
            'data' => $appointment,
        ], 201);
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        if ($appointment->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Forbidden.',
            ], 403);
        }

        $appointment->status = 'cancelled';
        $appointment->save();

        return response()->json([
            'message' => 'Appointment cancelled successfully.',
            'data' => $appointment,
        ]);
    }
}
