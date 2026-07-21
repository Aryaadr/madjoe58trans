@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <h2 class="mb-4">Riwayat Booking</h2>

        @if ($bookings->count() > 0)
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Mobil</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->id }}</td>
                            <td>{{ $booking->car->name ?? '-' }}</td>
                            <td>{{ $booking->start_date }}</td>
                            <td>{{ $booking->end_date }}</td>
                            <td>
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="badge bg-success">
                                    {{ $booking->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        @else
            <div class="alert alert-info">
                Belum ada riwayat booking.
            </div>
        @endif

    </div>
@endsection
