@extends('layouts.booking.app')

@section('title', 'Invoice Booking - Rental Mobil')

@section('content')
<div style="background: #FFFFFF; min-height: 80vh; padding: 40px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div style="background: #FFFFFF; border-radius: 20px; border: 1px solid #E0E0E0; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05); overflow: hidden; position: relative;">
                    <div style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(90deg, #8B0000, #DC143C);"></div>

                    <div style="background: #F8F9FA; padding: 20px 30px; border-bottom: 1px solid #E0E0E0; margin-top: 5px;">
                        <h4 style="color: #333333; font-weight: 700; margin: 0;">
                            <i style="color: #DC143C; margin-right: 10px;" class="fas fa-file-invoice"></i> 
                            Invoice Booking
                        </h4>
                    </div>

                    <div style="padding: 30px;">
                        <div style="text-align: center; padding-bottom: 20px; border-bottom: 2px solid #E0E0E0; margin-bottom: 20px;">
                            <i class="fas fa-car-side" style="font-size: 3rem; color: #DC143C; display: block; margin-bottom: 10px;"></i>
                            <h2 style="color: #DC143C; font-weight: 700; margin: 0; font-size: 1.8rem;">Rental Mobil</h2>
                            <p style="color: #888888;">Sewa Mobil Mudah & Nyaman</p>
                            <div style="background: #F8F9FA; border: 1px solid #E0E0E0; border-radius: 10px; padding: 8px 20px; display: inline-block; margin-top: 10px;">
                                <div style="color: #888888; font-size: 0.8rem; text-transform: uppercase;">Invoice Number</div>
                                <div style="color: #DC143C; font-weight: 700; font-size: 1.2rem;">#INV-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</div>
                            </div>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between;">
                                <div>
                                    <div style="color: #888888; font-size: 0.8rem;">Tanggal Invoice</div>
                                    <div style="color: #333333; font-weight: 600;">{{ date('d F Y', strtotime($booking->created_at)) }}</div>
                                </div>
                                <div>
                                    <div style="color: #888888; font-size: 0.8rem;">Pelanggan</div>
                                    <div style="color: #333333; font-weight: 600;">{{ $booking->user->name }}</div>
                                </div>
                                <div>
                                    <div style="color: #888888; font-size: 0.8rem;">Email</div>
                                    <div style="color: #333333; font-weight: 600;">{{ $booking->user->email }}</div>
                                </div>
                            </div>
                        </div>

                        <hr style="border-color: #E0E0E0;">

                        <div style="margin-bottom: 20px;">
                            <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #F0F0F0;">
                                <div style="color: #888888;">Mobil</div>
                                <div style="color: #333333; font-weight: 600;">{{ $booking->car->name }} ({{ $booking->car->brand }})</div>
                            </div>
                            <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #F0F0F0;">
                                <div style="color: #888888;">Harga / Hari</div>
                                <div style="color: #333333; font-weight: 600;">Rp {{ number_format($booking->car->price_per_day, 0, ',', '.') }}</div>
                            </div>
                            <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #F0F0F0;">
                                <div style="color: #888888;">Lama Sewa</div>
                                <div style="color: #333333; font-weight: 600;">{{ \Carbon\Carbon::parse($booking->start_date)->diffInDays($booking->end_date) }} Hari</div>
                            </div>
                            <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #F0F0F0;">
                                <div style="color: #888888;">Status</div>
                                <div>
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
                            @if($booking->notes)
                            <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; padding: 10px 0;">
                                <div style="color: #888888;">Catatan</div>
                                <div style="color: #333333; font-weight: 400;">{{ $booking->notes }}</div>
                            </div>
                            @endif
                        </div>

                        <div style="background: linear-gradient(135deg, rgba(139,0,0,0.05), rgba(220,20,60,0.05)); border: 2px solid #DC143C; border-radius: 12px; padding: 20px; display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: #888888; font-size: 1.1rem; font-weight: 600;">
                                <i style="color: #DC143C;" class="fas fa-money-bill-wave"></i> Total Pembayaran
                            </span>
                            <span style="color: #DC143C; font-size: 2rem; font-weight: 800;">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </span>
                        </div>

                        <div style="text-align: center; padding-top: 20px; border-top: 2px solid #E0E0E0; margin-top: 20px;">
                            <p style="color: #DC143C; font-weight: 600; font-size: 1.1rem;">Terima kasih telah menggunakan layanan kami!</p>
                            <p style="color: #888888; font-size: 0.85rem;">Untuk pertanyaan lebih lanjut, hubungi kami di info@rentalmobil.com</p>
                            <p style="color: #888888; font-size: 0.75rem; margin-top: 10px;">Invoice ini dibuat secara otomatis oleh sistem</p>
                        </div>

                        <div style="display: flex; gap: 10px; margin-top: 20px;">
                            <a href="{{ route('bookings.show', $booking) }}" style="background: transparent; color: #DC143C; border: 2px solid #DC143C; padding: 12px 35px; border-radius: 50px; font-weight: 600; text-decoration: none; display: inline-block;">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <a href="#" onclick="window.print()" style="background: linear-gradient(135deg, #8B0000, #DC143C); color: #FFFFFF; border: none; padding: 12px 35px; border-radius: 50px; font-weight: 600; text-decoration: none; display: inline-block; margin-left: auto; box-shadow: 0 4px 15px rgba(220,20,60,0.2);">
                                <i class="fas fa-print"></i> Cetak Invoice
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    @media print {
        .navbar-custom, .footer, .btn, .btn-hero, form {
            display: none !important;
        }
        body {
            padding-top: 0 !important;
            background: #FFFFFF;
        }
        .container {
            max-width: 100% !important;
            padding: 0 !important;
        }
        .col-lg-8 {
            max-width: 100% !important;
            flex: 0 0 100% !important;
        }
        .invoice-card {
            border: none !important;
            box-shadow: none !important;
        }
        .badge-status {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .border-print {
            border: 1px solid #E0E0E0 !important;
        }
    }
</style>
@endpush