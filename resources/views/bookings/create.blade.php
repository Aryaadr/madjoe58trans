@extends('layouts.booking.form')

@section('title', 'Booking Mobil - Rental Mobil')

@section('form-content')
    @if(session('error'))
        <div style="background: #F8D7DA; border: 1px solid #DC3545; color: #721C24; border-radius: 10px; padding: 15px 20px; margin-bottom: 20px;">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('bookings.store') }}" method="POST">
        @csrf
        <input type="hidden" name="car_id" value="{{ $car->id }}">

        <div class="row">
            <div class="col-md-6">
                <div style="background: #F8F9FA; border: 1px solid #E0E0E0; border-radius: 10px; padding: 12px 15px; margin-bottom: 15px;">
                    <div style="color: #888888; font-size: 0.8rem; text-transform: uppercase;">Mobil</div>
                    <div style="color: #333333; font-size: 1rem; font-weight: 600; margin-top: 3px;">{{ $car->name }}</div>
                    <div style="color: #888888; font-size: 0.85rem;">{{ $car->brand }} - {{ $car->year }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div style="background: #F8F9FA; border: 1px solid #E0E0E0; border-radius: 10px; padding: 12px 15px; margin-bottom: 15px;">
                    <div style="color: #888888; font-size: 0.8rem; text-transform: uppercase;">Harga / Hari</div>
                    <div style="color: #DC143C; font-size: 1rem; font-weight: 700; margin-top: 3px;">
                        Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label for="start_date" style="color: #333333; font-weight: 600; display: block; margin-bottom: 8px;">
                <i style="color: #DC143C;" class="fas fa-calendar-alt"></i> Tanggal Mulai
                <span style="color: #DC143C;">*</span>
            </label>
            <input type="date" name="start_date" id="start_date" 
                   style="background: #FFFFFF; border: 2px solid #E0E0E0; color: #333333; border-radius: 10px; padding: 12px 15px; width: 100%;"
                   value="{{ old('start_date') }}" required>
            @error('start_date')
                <div style="color: #dc3545; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label for="end_date" style="color: #333333; font-weight: 600; display: block; margin-bottom: 8px;">
                <i style="color: #DC143C;" class="fas fa-calendar-alt"></i> Tanggal Selesai
                <span style="color: #DC143C;">*</span>
            </label>
            <input type="date" name="end_date" id="end_date" 
                   style="background: #FFFFFF; border: 2px solid #E0E0E0; color: #333333; border-radius: 10px; padding: 12px 15px; width: 100%;"
                   value="{{ old('end_date') }}" required>
            @error('end_date')
                <div style="color: #dc3545; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label for="notes" style="color: #333333; font-weight: 600; display: block; margin-bottom: 8px;">
                <i style="color: #DC143C;" class="fas fa-sticky-note"></i> Catatan (Opsional)
            </label>
            <textarea name="notes" id="notes" 
                      style="background: #FFFFFF; border: 2px solid #E0E0E0; color: #333333; border-radius: 10px; padding: 12px 15px; width: 100%; min-height: 100px;"
                      rows="3" placeholder="Tambahkan catatan untuk pemesanan">{{ old('notes') }}</textarea>
        </div>

        <div style="background: linear-gradient(135deg, rgba(139,0,0,0.05), rgba(220,20,60,0.05)); border: 2px solid #DC143C; border-radius: 12px; padding: 20px; text-align: center; margin-top: 20px;">
            <div style="color: #888888; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">
                <i style="color: #DC143C; margin-right: 8px;" class="fas fa-money-bill-wave"></i> Total Harga
            </div>
            <div style="color: #DC143C; font-size: 2.5rem; font-weight: 800; margin-top: 5px;">
                Rp <span id="totalPrice">0</span> <small style="font-size: 1rem; font-weight: 400; color: #888888;">/ hari</small>
            </div>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <a href="{{ route('cars.show', $car) }}" style="background: transparent; color: #DC143C; border: 2px solid #DC143C; padding: 12px 35px; border-radius: 50px; font-weight: 600; text-decoration: none; display: inline-block;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="submit" style="background: linear-gradient(135deg, #8B0000, #DC143C); color: #FFFFFF; border: none; padding: 12px 35px; border-radius: 50px; font-weight: 600; box-shadow: 0 4px 15px rgba(220,20,60,0.2); margin-left: auto;">
                <i class="fas fa-check"></i> Konfirmasi Booking
            </button>
        </div>
    </form>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startDate = document.getElementById('start_date');
            const endDate = document.getElementById('end_date');
            const totalPrice = document.getElementById('totalPrice');
            const pricePerDay = {{ $car->price_per_day }};

            function calculateTotal() {
                if (startDate.value && endDate.value) {
                    const start = new Date(startDate.value);
                    const end = new Date(endDate.value);
                    const diffTime = Math.abs(end - start);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                    if (diffDays > 0) {
                        const total = diffDays * pricePerDay;
                        totalPrice.textContent = total.toLocaleString('id-ID');
                    } else {
                        totalPrice.textContent = '0';
                    }
                }
            }

            startDate.addEventListener('change', calculateTotal);
            endDate.addEventListener('change', calculateTotal);

            const today = new Date().toISOString().split('T')[0];
            startDate.setAttribute('min', today);
            endDate.setAttribute('min', today);

            if (startDate.value && endDate.value) {
                calculateTotal();
            }
        });
    </script>
    @endpush
@endsection