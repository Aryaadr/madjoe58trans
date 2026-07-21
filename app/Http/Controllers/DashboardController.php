<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Jika admin, tampilkan admin dashboard
        if ($user->role === 'admin') {
            return $this->adminDashboard();
        }

        // Jika user biasa
        $totalBookings = Booking::where('user_id', Auth::id())->count();
        $activeBookings = Booking::where('user_id', Auth::id())
            ->whereIn('status', ['confirmed', 'ongoing'])
            ->count();
        $totalSpent = Booking::where('user_id', Auth::id())
            ->where('status', 'completed')
            ->sum('total_price');
        $recentBookings = Booking::where('user_id', Auth::id())
            ->with('car')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalBookings',
            'activeBookings',
            'totalSpent',
            'recentBookings'
        ));
    }

    public function adminDashboard()
    {
        $totalCars = Car::count();
        $availableCars = Car::where('status', 'available')->count();
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $recentBookings = Booking::with(['user', 'car'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalCars',
            'availableCars',
            'totalBookings',
            'pendingBookings',
            'recentBookings'
        ));
    }
}
