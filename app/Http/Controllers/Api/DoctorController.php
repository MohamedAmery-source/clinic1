<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::with('specialty');

        if ($request->filled('specialty_id')) {
            $query->where('specialty_id', $request->integer('specialty_id'));
        }

        return response()->json([
            'data' => $query->paginate(12),
        ]);
    }

    public function show(Doctor $doctor)
    {
        $doctor->load('specialty');

        return response()->json([
            'data' => $doctor,
        ]);
    }
}
