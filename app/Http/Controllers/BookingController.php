<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Specialty;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        // جلب البيانات مع العلاقات
        $specialties = Specialty::all();
        $doctors = Doctor::with('specialty')->get();
        
        return view('booking.index', compact('specialties', 'doctors'));
    }

    public function confirm(Request $request)
    {
        // تحقق من البيانات
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'specialty_id' => 'required|exists:specialties,id',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|string',
            'patient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'notes' => 'nullable|string'
        ]);

        try {
            // إنشاء الحجز
            $appointment = Appointment::create([
                'user_id' => Auth::id() ?? 1, // استخدام ID 1 إذا لم يكن هناك مستخدم مسجل
                'doctor_id' => $request->doctor_id,
                'specialty_id' => $request->specialty_id,
                'date' => $request->date,
                'time' => $request->time,
                'status' => 'معلق',
                'patient_name' => $request->patient_name,
                'phone' => $request->phone,
                'notes' => $request->notes
            ]);

            return redirect()->route('home')->with([
                'success' => 'تم حجز الموعد بنجاح! سنقوم بالتواصل معك لتأكيد الحجز.'
            ]);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء حجز الموعد. يرجى المحاولة مرة أخرى.');
        }
    }
}