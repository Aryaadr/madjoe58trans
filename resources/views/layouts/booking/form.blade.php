@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow border-0">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-car"></i>
                        Booking Mobil
                    </h4>
                </div>

                <div class="card-body">
                    @yield('form-content')
                </div>
            </div>

        </div>
    </div>
</div>
@endsection