<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the cars (admin).
     */
    public function index(Request $request)
    {
        $query = Car::query();

        if ($request->has('search') && $request->search) {
            $query->where('name', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('brand', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('plate_number', 'LIKE', '%' . $request->search . '%');
        }

        $cars = $query->orderBy('created_at', 'desc')->paginate(10);

        // Kirim data cars ke view
        return view('admin.cars.index', compact('cars'));
    }

    /**
     * Show the form for creating a new car.
     */
    public function create()
    {
        return view('admin.cars.create');
    }

    /**
     * Store a newly created car in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . date('Y') + 1,
            'plate_number' => 'nullable|string|max:20',
            'seats' => 'required|integer|min:1|max:20',
            'transmission' => 'required|in:Manual,Automatic',
            'price_per_day' => 'required|numeric|min:0',
            'status' => 'required|in:Tersedia,Disewa',
            'description' => 'nullable|string',
        ]);

        $car = Car::create($request->all());

        return redirect()->route('admin.cars.index')
                         ->with('success', 'Mobil ' . $car->name . ' berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified car.
     */
    public function edit(Car $car)
    {
        return view('admin.cars.edit', compact('car'));
    }

    /**
     * Update the specified car in storage.
     */
    public function update(Request $request, Car $car)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . date('Y') + 1,
            'plate_number' => 'nullable|string|max:20',
            'seats' => 'required|integer|min:1|max:20',
            'transmission' => 'required|in:Manual,Automatic',
            'price_per_day' => 'required|numeric|min:0',
            'status' => 'required|in:Tersedia,Disewa',
            'description' => 'nullable|string',
        ]);

        $car->update($request->all());

        return redirect()->route('admin.cars.index')
                         ->with('success', 'Mobil ' . $car->name . ' berhasil diperbarui!');
    }

    /**
     * Remove the specified car from storage.
     */
    public function destroy(Car $car)
    {
        $name = $car->name;
        $car->delete();

        return redirect()->route('admin.cars.index')
                         ->with('success', 'Mobil ' . $name . ' berhasil dihapus!');
    }
}