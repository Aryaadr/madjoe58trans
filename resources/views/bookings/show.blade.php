@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Booking Berhasil</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>ID Booking:</strong> {{ $booking->id }}</p>
            <p><strong>Mobil:</strong> {{ $booking->car->name ?? '-' }}</p>
            <p><strong>Tanggal Mulai:</strong> {{ $booking->start_date }}</p>
            <p><strong>Tanggal Selesai:</strong> {{ $booking->end_date }}</p>
            <p><strong>Status:</strong> {{ $booking->status }}</p>
        </div>
    </div>

    <a href="{{ route('dashboard') }}" class="btn btn-primary mt-3">
        Kembali ke Dashboard
    </a>
</div>
@endsection