<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $car = Car::findOrFail($request->car_id);
        
        if ($car->status != 'Tersedia') {
            return redirect()->back()->with('error', 'Mobil tidak tersedia untuk disewa.');
        }
        
        return view('bookings.create', compact('car'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'notes' => 'nullable|string'
        ]);

        $car = Car::findOrFail($request->car_id);
        
        if ($car->status != 'Tersedia') {
            return redirect()->back()->with('error', 'Mobil tidak tersedia.');
        }

        $start = new \DateTime($request->start_date);
        $end = new \DateTime($request->end_date);
        $days = $start->diff($end)->days;
        $totalPrice = $days * $car->price_per_day;

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'car_id' => $car->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'notes' => $request->notes
        ]);

        // Update car status
        $car->update(['status' => 'Disewa']);

        return redirect()->route('bookings.show', $booking)
                         ->with('success', 'Booking berhasil dibuat!');
    }

    public function show(Booking $booking)
    {
        if ($booking->user_id != Auth::id()) {
            abort(403);
        }
        
        return view('bookings.show', compact('booking'));
    }

    public function history()
    {
        $bookings = Booking::where('user_id', Auth::id())
                          ->with('car')
                          ->orderBy('created_at', 'desc')
                          ->paginate(10);
        
        return view('bookings.history', compact('bookings'));
    }

    public function destroy(Booking $booking)
    {
        if ($booking->user_id != Auth::id()) {
            abort(403);
        }
        
        if ($booking->status == 'pending') {
            $booking->car->update(['status' => 'Tersedia']);
            $booking->update(['status' => 'cancelled']);
            return redirect()->route('bookings.history')
                             ->with('success', 'Booking berhasil dibatalkan.');
        }
        
        return redirect()->back()->with('error', 'Booking tidak dapat dibatalkan.');
    }
}