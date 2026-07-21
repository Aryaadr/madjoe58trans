<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the cars (public).
     */
    public function index(Request $request)
    {
        $query = Car::query();

        if ($request->has('search') && $request->search) {
            $query->where('name', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('brand', 'LIKE', '%' . $request->search . '%');
        }

        $cars = $query->paginate(9);

        // Pastikan view yang benar
        return view('cars.index', compact('cars'));
    }

    /**
     * Display the specified car.
     */
    public function show(Car $car)
    {
        return view('cars.show', compact('car'));
    }
}