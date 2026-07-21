<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'brand', 
        'year',
        'plate_number', // Tambahkan ini
        'seats', 
        'transmission',
        'price_per_day', 
        'status', 
        'description', 
        'image'
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
        'year' => 'integer',
        'seats' => 'integer'
    ];

    protected $attributes = [
        'plate_number' => null,
        'seats' => 5,
        'transmission' => 'Manual',
        'status' => 'Tersedia'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'Tersedia');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'LIKE', "%{$search}%")
                     ->orWhere('brand', 'LIKE', "%{$search}%")
                     ->orWhere('plate_number', 'LIKE', "%{$search}%");
    }
}