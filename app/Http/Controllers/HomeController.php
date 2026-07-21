<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        // Ambil 3 mobil populer yang tersedia
        try {
            $popularCars = Car::where('status', 'Tersedia')->limit(3)->get();
        } catch (\Exception $e) {
            $popularCars = collect([]);
        }

        return view('welcome', compact('popularCars'));
    }
}