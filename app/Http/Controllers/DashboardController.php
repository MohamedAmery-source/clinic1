<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;

class DashboardController extends Controller
{
    public function index()
    {
        $upcoming = Appointment::where('user_id', Auth::id())->where('status', 'قادم')->orderBy('date')->get();
        $all = Appointment::where('user_id', Auth::id())->orderByDesc('date')->get();
        return view('dashboard.index', compact('upcoming', 'all'));
    }
}
