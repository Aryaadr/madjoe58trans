@extends('layouts.booking.app')

@section('title', 'Riwayat Booking - Rental Mobil')

@section('content')
<div style="background: #FFFFFF; min-height: 80vh; padding: 40px 0;">
    <div class="container">
        <div class="text-center">
            <h2 style="color: #333333; font-size: 2rem; font-weight: 700; margin-bottom: 5px;">
                Riwayat <span style="color: #DC143C;">Booking</span>
            </h2>
            <p style="color: #888888; font-size: 0.9rem; margin-bottom: 30px;">
                Daftar semua pemesanan mobil Anda
            </p>
        </div>

        @if($bookings->isEmpty())
            <div style="text-align: center; padding: 60px 20px;">
                <i class="fas fa-history" style="font-size: 4rem; color: #DC143C; opacity: 0.4; display: block; margin-bottom: 15px;"></i>
                <h4 style="color: #333333; font-weight: 600;">Belum ada riwayat booking</h4>
                <p style="color: #888888;">Mulai sewa mobil sekarang!</p>
                <a href="{{ route('cars.index') }}" style="background: linear-gradient(135deg, #8B0000, #DC143C); color: #FFFFFF; border: none; padding: 12px 35px; border-radius: 50px; font-weight: 600; display: inline-block; text-decoration: none; margin-top: 15px;">
                    <i class="fas fa-car"></i> Lihat Mobil
                </a>
            </div>
        @else
            <div style="background: #FFFFFF; border: 1px solid #E0E0E0; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.04);">
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; margin: 0;">
                        <thead style="background: linear-gradient(135deg, #8B0000, #DC143C);">
                            <tr>
                                <th style="color: #FFFFFF; font-weight: 700; padding: 14px 18px; border: none; font-size: 0.85rem; text-align: center; width: 50px;">ID</th>
                                <th style="color: #FFFFFF; font-weight: 700; padding: 14px 18px; border: none; font-size: 0.85rem;">Mobil</th>
                                <th style="color: #FFFFFF; font-weight: 700; padding: 14px 18px; border: none; font-size: 0.85rem; text-align: center;">Mulai</th>
                                <th style="color: #FFFFFF; font-weight: 700; padding: 14px 18px; border: none; font-size: 0.85rem; text-align: center;">Selesai</th>
                                <th style="color: #FFFFFF; font-weight: 700; padding: 14px 18px; border: none; font-size: 0.85rem; text-align: center;">Total</th>
                                <th style="color: #FFFFFF; font-weight: 700; padding: 14px 18px; border: none; font-size: 0.85rem; text-align: center;">Status</th>
                                <th style="color: #FFFFFF; font-weight: 700; padding: 14px 18px; border: none; font-size: 0.85rem; text-align: center; width: 160px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $booking)
                            <tr style="border-bottom: 1px solid #F0F0F0;">
                                <td style="padding: 12px 18px; color: #888888; font-weight: 600; text-align: center;">#{{ $booking->id }}</td>
                                <td style="padding: 12px 18px; color: #DC143C; font-weight: 600;">{{ $booking->car->name }}</td>
                                <td style="padding: 12px 18px; color: #666666; text-align: center;">{{ date('d/m/Y', strtotime($booking->start_date)) }}</td>
                                <td style="padding: 12px 18px; color: #666666; text-align: center;">{{ date('d/m/Y', strtotime($booking->end_date)) }}</td>
                                <td style="padding: 12px 18px; color: #DC143C; font-weight: 700; text-align: center;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                <td style="padding: 12px 18px; text-align: center;">
                                    @php
                                        $statusClass = [
                                            'pending' => 'background:#FFF3CD; color:#856404; border:1px solid #FFC107;',
                                            'confirmed' => 'background:#D1ECF1; color:#0C5460; border:1px solid #17A2B8;',
                                            'active' => 'background:#CCE5FF; color:#004085; border:1px solid #007BFF;',
                                            'completed' => 'background:#D4EDDA; color:#155724; border:1px solid #28A745;',
                                            'cancelled' => 'background:#F8D7DA; color:#721C24; border:1px solid #DC3545;'
                                        ];
                                    @endphp
                                    <span style="padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; display: inline-block; {{ $statusClass[$booking->status] ?? 'background:#FFF3CD; color:#856404; border:1px solid #FFC107;' }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                <td style="padding: 12px 18px; text-align: center;">
                                    <div style="display: flex; gap: 6px; flex-wrap: wrap; justify-content: center;">
                                        <a href="{{ route('bookings.show', $booking) }}" style="background: linear-gradient(135deg, #8B0000, #DC143C); color: #FFFFFF; padding: 5px 14px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-decoration: none; display: inline-block;">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                        @if($booking->status == 'pending')
                                            <form action="{{ route('bookings.destroy', $booking) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="background: #DC3545; color: #FFFFFF; padding: 5px 14px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; border: none; cursor: pointer;" onclick="return confirm('Batalkan booking ini?')">
                                                    <i class="fas fa-times"></i> Batal
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div style="margin-top: 25px; display: flex; justify-content: center;">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</div>
@endsection