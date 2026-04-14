<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Reservation;
use App\Models\Guest;
use Inertia\Inertia;
use Carbon\Carbon;
use Throwable;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_rooms' => 0,
            'available_rooms' => 0,
            'booked_rooms' => 0,
            'total_guests' => 0,
            'today_check_ins' => 0,
            'today_check_outs' => 0,
            'monthly_revenue' => 0,
        ];

        $recentReservations = collect();
        $loadError = null;

        try {
            $stats['total_rooms'] = Room::count();
            $stats['available_rooms'] = Room::where('status', 'available')->count();
            $stats['booked_rooms'] = Room::where('status', 'booked')->count();
            $stats['total_guests'] = Guest::count();
            $stats['today_check_ins'] = Reservation::where('check_in_date', Carbon::today())
                ->where('status', 'confirmed')
                ->count();
            $stats['today_check_outs'] = Reservation::where('check_out_date', Carbon::today())
                ->where('status', 'checked_in')
                ->count();
            $recentReservations = Reservation::with(['room', 'guest'])
                ->latest()
                ->take(5)
                ->get();
            $stats['monthly_revenue'] = Reservation::where('status', 'checked_out')
                ->whereMonth('created_at', Carbon::now()->month)
                ->sum('total_price');
        } catch (Throwable $exception) {
            report($exception);
            $loadError = 'Dashboard data is not available yet. Check your database setup, then refresh this page.';
        }

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'recent_reservations' => $recentReservations,
            'load_error' => $loadError,
            'meta' => [
                'title' => 'Dashboard',
                'description' => 'Hotel management dashboard overview'
            ]
        ]);
    }
}
