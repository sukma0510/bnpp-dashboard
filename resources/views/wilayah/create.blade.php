@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Input Data Wilayah</h3>

    <form action="{{ route('wilayah.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Provinsi</label>
            <input class="form-control" name="provinsi" required>
        </div>

        <div class="mb-3">
            <label>Kota/Kabupaten</label>
            <input class="form-control" name="kota" required>
        </div>

        <div class="mb-3">
            <label>Kecamatan</label>
            <input class="form-control" name="kecamatan" required>
        </div>

        <div class="mb-3">
            <label>Desa</label>
            <input class="form-control" name="desa" required>
        </div>

        <div class="mb-3">
            <label>Latitude</label>
            <input class="form-control" name="latitude" required>
        </div>

        <div class="mb-3">
            <label>Longitude</label>
            <input class="form-control" name="longitude" required>
        </div>

        <button class="btn btn-primary" type="submit">Simpan</button>
        <a href="{{ route('wilayah.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
