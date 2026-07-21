@extends('layouts.app')

@section('title', 'Kelola Booking - Admin')

@section('content')
    <div style="background: #FFFFFF; min-height: 80vh; padding: 30px 0;">
        <div class="container">
            <div
                style="background: #FFFFFF; padding: 20px 25px; margin-bottom: 25px; border-radius: 15px; border: 1px solid #E0E0E0;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                    <div>
                        <h2 style="color: #333333; font-weight: 700; font-size: 1.8rem; margin: 0;">
                            <i style="color: #DC143C; margin-right: 12px;" class="fas fa-calendar-check"></i>
                            Kelola <span style="color: #DC143C;">Booking</span>
                        </h2>
                        <p style="color: #888888; font-size: 0.95rem; margin-top: 5px;">
                            <i style="color: #DC143C;" class="fas fa-database"></i>
                            Total: <strong style="color: #DC143C;">{{ $bookings->total() }}</strong> booking
                        </p>
                    </div>
                    <a href="{{ route('admin.dashboard') }}"
                        style="background: transparent; color: #DC143C; border: 2px solid #DC143C; padding: 10px 25px; border-radius: 50px; font-weight: 600; font-size: 0.9rem; text-decoration: none; display: inline-block;">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div
                    style="background: #D4EDDA; border: 1px solid #28A745; color: #155724; border-radius: 10px; padding: 15px 20px; margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <div style="background: #FFFFFF; border: 1px solid #E0E0E0; border-radius: 15px; overflow: hidden;">
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; margin: 0;">
                        <thead style="background: linear-gradient(135deg, #8B0000, #DC143C);">
                            <tr>
                                <th
                                    style="color: #FFFFFF; font-weight: 700; padding: 14px 18px; border: none; font-size: 0.85rem; text-align: center; width: 50px;">
                                    ID</th>
                                <th
                                    style="color: #FFFFFF; font-weight: 700; padding: 14px 18px; border: none; font-size: 0.85rem;">
                                    <i class="fas fa-car"></i> Mobil</th>
                                <th
                                    style="color: #FFFFFF; font-weight: 700; padding: 14px 18px; border: none; font-size: 0.85rem;">
                                    <i class="fas fa-user"></i> User</th>
                                <th
                                    style="color: #FFFFFF; font-weight: 700; padding: 14px 18px; border: none; font-size: 0.85rem; text-align: center;">
                                    <i class="fas fa-calendar-alt"></i> Mulai</th>
                                <th
                                    style="color: #FFFFFF; font-weight: 700; padding: 14px 18px; border: none; font-size: 0.85rem; text-align: center;">
                                    <i class="fas fa-calendar-alt"></i> Selesai</th>
                                <th
                                    style="color: #FFFFFF; font-weight: 700; padding: 14px 18px; border: none; font-size: 0.85rem; text-align: center;">
                                    <i class="fas fa-money-bill-wave"></i> Total</th>
                                <th
                                    style="color: #FFFFFF; font-weight: 700; padding: 14px 18px; border: none; font-size: 0.85rem; text-align: center;">
                                    <i class="fas fa-circle"></i> Status</th>
                                <th
                                    style="color: #FFFFFF; font-weight: 700; padding: 14px 18px; border: none; font-size: 0.85rem; text-align: center; width: 160px;">
                                    <i class="fas fa-cog"></i> Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                                <tr style="border-bottom: 1px solid #F0F0F0;">
                                    <td style="padding: 12px 18px; color: #888888; font-weight: 600; text-align: center;">
                                        #{{ $booking->id }}</td>
                                    <td style="padding: 12px 18px; color: #DC143C; font-weight: 600;">
                                        {{ $booking->car->name }}</td>
                                    <td style="padding: 12px 18px; color: #333333;">{{ $booking->user->name }}</td>
                                    <td style="padding: 12px 18px; color: #666666; text-align: center;">
                                        {{ date('d/m/Y', strtotime($booking->start_date)) }}</td>
                                    <td style="padding: 12px 18px; color: #666666; text-align: center;">
                                        {{ date('d/m/Y', strtotime($booking->end_date)) }}</td>
                                    <td style="padding: 12px 18px; color: #DC143C; font-weight: 700; text-align: center;">Rp
                                        {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                    <td style="padding: 12px 18px; text-align: center;">
                                        @php
                                            $statusClass = [
                                                'pending' =>
                                                    'background:#FFF3CD; color:#856404; border:1px solid #FFC107;',
                                                'confirmed' =>
                                                    'background:#D1ECF1; color:#0C5460; border:1px solid #17A2B8;',
                                                'active' =>
                                                    'background:#CCE5FF; color:#004085; border:1px solid #007BFF;',
                                                'completed' =>
                                                    'background:#D4EDDA; color:#155724; border:1px solid #28A745;',
                                                'cancelled' =>
                                                    'background:#F8D7DA; color:#721C24; border:1px solid #DC3545;',
                                            ];
                                        @endphp
                                        <span
                                            style="padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; display: inline-block; {{ $statusClass[$booking->status] ?? 'background:#FFF3CD; color:#856404; border:1px solid #FFC107;' }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                    <td style="padding: 12px 18px; text-align: center;">
                                        <div style="display: flex; gap: 6px; flex-wrap: wrap; justify-content: center;">
                                            <a href="{{ route('admin.bookings.edit', $booking) }}"
                                                style="background: linear-gradient(135deg, #8B0000, #DC143C); color: #FFFFFF; padding: 5px 14px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-decoration: none; display: inline-block;">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST"
                                                style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    style="background: #DC3545; color: #FFFFFF; padding: 5px 14px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; border: none; cursor: pointer;"
                                                    onclick="return confirm('Yakin hapus booking #{{ $booking->id }}?')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 60px 20px;">
                                        <i class="fas fa-calendar-times"
                                            style="font-size: 3.5rem; color: #DC143C; opacity: 0.4; display: block; margin-bottom: 15px;"></i>
                                        <h4 style="color: #333333; font-weight: 600; margin-bottom: 8px;">Belum ada booking
                                        </h4>
                                        <p style="color: #888888;">Belum ada pemesanan yang masuk</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div style="margin-top: 25px; display: flex; justify-content: center;">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
@endsection
