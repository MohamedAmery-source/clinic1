<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Specialty;
use App\Models\Doctor;

class HomeController extends Controller
{
    public function index()
    {
        // التأكد من وجود بيانات
        if (Specialty::count() === 0) {
            \Artisan::call('db:seed');
        }
        
        $specialties = Specialty::all();
        $doctors = Doctor::with('specialty')->take(6)->get();
        
        return view('home', compact('specialties', 'doctors'));
    }

    public function specialties()
    {
        $specialties = Specialty::withCount('doctors')->get();
        return view('specialties.index', compact('specialties'));
    }
}