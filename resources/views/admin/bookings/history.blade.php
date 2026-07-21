@extends('layouts.app')

@section('title', 'History Booking')

@section('content')
<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-clock-history"></i> History Booking</h2>

    @if($bookings->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-clock-history fs-1 text-muted"></i>
            <p class="mt-3">Belum ada riwayat booking.</p>
            <a href="{{ route('cars.index') }}" class="btn btn-primary">Cari Mobil</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Kode Booking</th>
                        <th>Mobil</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                    <tr>
                        <td><strong>{{ $booking->booking_code }}</strong></td>
                        <td>{{ $booking->car->name }}</td>
                        <td>{{ date('d/m/Y', strtotime($booking->start_date)) }}</td>
                        <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $booking->status_badge }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('booking.invoice', $booking) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection