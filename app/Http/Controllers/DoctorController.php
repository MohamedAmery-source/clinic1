<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Specialty;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::with('specialty');

        if ($request->filled('specialty_id')) {
            $query->where('specialty_id', $request->specialty_id);
        }

        $doctors = $query->paginate(12)->withQueryString();
        $specialties = Specialty::all(); // ⬅ هذا السطر مهم جداً
        
        return view('doctors.index', compact('doctors', 'specialties'));
    }

    public function show(Doctor $doctor)
    {
        $doctor->load('specialty');
        return view('doctors.show', compact('doctor'));
    }
}