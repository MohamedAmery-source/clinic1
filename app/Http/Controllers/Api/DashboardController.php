<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $upcoming = Appointment::where('user_id', $userId)
            ->where('status', 'pending')
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        $all = Appointment::where('user_id', $userId)
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->get();

        return response()->json([
            'data' => [
                'upcoming' => $upcoming,
                'all' => $all,
                'stats' => [
                    'upcoming_count' => $upcoming->count(),
                    'total_count' => $all->count(),
                    'cancelled_count' => $all->where('status', 'cancelled')->count(),
                ],
            ],
        ]);
    }
}
