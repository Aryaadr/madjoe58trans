@extends('layouts.booking.app')

@section('content')
<div style="background: #FFFFFF; min-height: 80vh; padding: 40px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div style="background: #FFFFFF; border-radius: 20px; border: 1px solid #E0E0E0; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05); overflow: hidden; position: relative;">
                    <!-- Garis atas merah -->
                    <div style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(90deg, #8B0000, #DC143C);"></div>

                    <div style="background: #F8F9FA; padding: 20px 30px; border-bottom: 1px solid #E0E0E0; margin-top: 5px;">
                        <h4 style="color: #333333; font-weight: 700; margin: 0;">
                            <i style="color: #DC143C; margin-right: 10px;" class="fas fa-calendar-plus"></i> 
                            Form Booking
                        </h4>
                    </div>

                    <div style="padding: 30px;">
                        @yield('form-content')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection