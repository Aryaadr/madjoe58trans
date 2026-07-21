@extends('layouts.app')

@section('title', 'Edit Booking - Admin')

@section('content')
<div style="background: #FFFFFF; min-height: 80vh; padding: 30px 0;">
    <div class="container">
        <!-- HEADER -->
        <div style="background: #FFFFFF; padding: 20px 25px; margin-bottom: 25px; border-radius: 15px; border: 1px solid #E0E0E0;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                <div>
                    <h2 style="color: #333333; font-weight: 700; font-size: 1.8rem; margin: 0;">
                        <i style="color: #DC143C; margin-right: 12px;" class="fas fa-edit"></i> 
                        Edit <span style="color: #DC143C;">Booking</span>
                    </h2>
                    <p style="color: #888888; font-size: 0.95rem; margin-top: 5px;">
                        Edit status booking #{{ $booking->id }}
                    </p>
                </div>
                <a href="{{ route('admin.bookings.index') }}" style="background: transparent; color: #DC143C; border: 2px solid #DC143C; padding: 10px 25px; border-radius: 50px; font-weight: 600; font-size: 0.9rem; text-decoration: none; display: inline-block;">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        @if(session('success'))
            <div style="background: #D4EDDA; border: 1px solid #28A745; color: #155724; border-radius: 10px; padding: 15px 20px; margin-bottom: 20px;">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background: #F8D7DA; border: 1px solid #DC3545; color: #721C24; border-radius: 10px; padding: 15px 20px; margin-bottom: 20px;">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <div style="background: #FFFFFF; border: 1px solid #E0E0E0; border-radius: 15px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.04);">
            <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div style="background: #F8F9FA; border: 1px solid #E0E0E0; border-radius: 10px; padding: 12px 15px; margin-bottom: 15px;">
                            <div style="color: #888888; font-size: 0.8rem; text-transform: uppercase;">Mobil</div>
                            <div style="color: #333333; font-size: 1rem; font-weight: 600; margin-top: 3px;">{{ $booking->car->name }}</div>
                            <div style="color: #888888; font-size: 0.85rem;">{{ $booking->car->brand }} - {{ $booking->car->year }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div style="background: #F8F9FA; border: 1px solid #E0E0E0; border-radius: 10px; padding: 12px 15px; margin-bottom: 15px;">
                            <div style="color: #888888; font-size: 0.8rem; text-transform: uppercase;">User</div>
                            <div style="color: #333333; font-size: 1rem; font-weight: 600; margin-top: 3px;">{{ $booking->user->name }}</div>
                            <div style="color: #888888; font-size: 0.85rem;">{{ $booking->user->email }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div style="background: #F8F9FA; border: 1px solid #E0E0E0; border-radius: 10px; padding: 12px 15px; margin-bottom: 15px;">
                            <div style="color: #888888; font-size: 0.8rem; text-transform: uppercase;">Tanggal Mulai</div>
                            <div style="color: #333333; font-size: 1rem; font-weight: 600; margin-top: 3px;">{{ date('d F Y', strtotime($booking->start_date)) }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div style="background: #F8F9FA; border: 1px solid #E0E0E0; border-radius: 10px; padding: 12px 15px; margin-bottom: 15px;">
                            <div style="color: #888888; font-size: 0.8rem; text-transform: uppercase;">Tanggal Selesai</div>
                            <div style="color: #333333; font-size: 1rem; font-weight: 600; margin-top: 3px;">{{ date('d F Y', strtotime($booking->end_date)) }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div style="background: #F8F9FA; border: 1px solid #E0E0E0; border-radius: 10px; padding: 12px 15px; margin-bottom: 15px;">
                            <div style="color: #888888; font-size: 0.8rem; text-transform: uppercase;">Lama Sewa</div>
                            <div style="color: #333333; font-size: 1rem; font-weight: 600; margin-top: 3px;">
                                {{ \Carbon\Carbon::parse($booking->start_date)->diffInDays($booking->end_date) }} Hari
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div style="background: #F8F9FA; border: 1px solid #E0E0E0; border-radius: 10px; padding: 12px 15px; margin-bottom: 15px;">
                            <div style="color: #888888; font-size: 0.8rem; text-transform: uppercase;">Total Harga</div>
                            <div style="color: #DC143C; font-size: 1rem; font-weight: 700; margin-top: 3px;">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div style="background: #F8F9FA; border: 1px solid #E0E0E0; border-radius: 10px; padding: 12px 15px; margin-bottom: 15px;">
                            <div style="color: #888888; font-size: 0.8rem; text-transform: uppercase;">Status Saat Ini</div>
                            <div style="color: #333333; font-size: 1rem; font-weight: 600; margin-top: 3px;">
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
                            </div>
                        </div>
                    </div>
                </div>

                <hr style="border-color: #E0E0E0;">

                <div style="margin-bottom: 20px;">
                    <label for="status" style="color: #333333; font-weight: 600; display: block; margin-bottom: 8px;">
                        <i style="color: #DC143C;" class="fas fa-edit"></i> Ubah Status
                    </label>
                    <select name="status" id="status" style="background: #FFFFFF; border: 2px solid #E0E0E0; color: #333333; border-radius: 10px; padding: 12px 15px; width: 100%;" required>
                        <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="active" {{ $booking->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                @if($booking->notes)
                <div style="margin-bottom: 20px;">
                    <label style="color: #333333; font-weight: 600; display: block; margin-bottom: 8px;">
                        <i style="color: #DC143C;" class="fas fa-sticky-note"></i> Catatan
                    </label>
                    <div style="background: #F8F9FA; border: 1px solid #E0E0E0; border-radius: 10px; padding: 12px 15px;">
                        <div style="color: #333333; font-weight: 400;">{{ $booking->notes }}</div>
                    </div>
                </div>
                @endif

                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" style="background: linear-gradient(135deg, #8B0000, #DC143C); color: #FFFFFF; border: none; padding: 12px 35px; border-radius: 50px; font-weight: 600; box-shadow: 0 4px 15px rgba(220,20,60,0.2);">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.bookings.index') }}" style="background: transparent; color: #DC143C; border: 2px solid #DC143C; padding: 12px 35px; border-radius: 50px; font-weight: 600; text-decoration: none; display: inline-block;">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection