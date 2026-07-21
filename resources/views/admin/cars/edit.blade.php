@extends('layouts.app')

@section('title', 'Edit Mobil')

@section('content')
    <div class="container mt-4">

        <h2>Edit Mobil</h2>


        <form action="{{ route('admin.cars.update', $car->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Gambar Saat Ini</label><br>

                @if ($car->image)
                    <img src="{{ asset('storage/' . $car->image) }}" width="200" class="img-thumbnail">
                @else
                    <p>Tidak ada gambar</p>
                @endif
            </div>

            <div class="mb-3">
                <label>Ganti Gambar Mobil</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>


            <div class="mb-3">
                <label>Nama Mobil</label>
                <input type="text" name="name" class="form-control" value="{{ $car->name }}">
            </div>

            <div class="mb-3">
                <label>Merk</label>
                <input type="text" name="brand" class="form-control" value="{{ $car->brand }}">
            </div>

            <div class="mb-3">
                <label>Tahun</label>
                <input type="number" name="year" class="form-control" value="{{ $car->year }}">
            </div>

            <div class="mb-3">
                <label>Harga per Hari</label>
                <input type="number" name="price_per_day" class="form-control" value="{{ $car->price_per_day }}">
            </div>

            <div class="mb-3">
                <label>Nomor Plat</label>
                <input type="text" name="plate_number" class="form-control" value="{{ $car->plate_number }}">
            </div>

            <div class="mb-3">
                <label>Jumlah Kursi</label>
                <input type="number" name="seats" class="form-control" value="{{ $car->seats }}">
            </div>

            <div class="mb-3">
                <label>Transmisi</label>
                <select name="transmission" class="form-control">
                    <option value="Manual" {{ $car->transmission == 'Manual' ? 'selected' : '' }}>
                        Manual
                    </option>
                    <option value="Automatic" {{ $car->transmission == 'Automatic' ? 'selected' : '' }}>
                        Automatic
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Tersedia" {{ $car->status == 'Tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>
                    <option value="Disewa" {{ $car->status == 'Disewa' ? 'selected' : '' }}>
                        Disewa
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" rows="3">{{ $car->description }}</textarea>
            </div>

            <button type="submit" class="btn btn-danger">
                Update Mobil
            </button>

        </form>

    </div>
@endsection
