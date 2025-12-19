@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">✏️ Edit Wilayah</h3>

    <form action="{{ route('admin.wilayah.update', $wilayah->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Provinsi</label>
                <input type="text" name="provinsi" value="{{ $wilayah->provinsi }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Kabupaten</label>
                <input type="text" name="kabupaten" value="{{ $wilayah->kabupaten }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Kecamatan</label>
                <input type="text" name="kecamatan" value="{{ $wilayah->kecamatan }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Desa</label>
                <input type="text" name="desa" value="{{ $wilayah->desa }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Status IDM 2024</label>
                <input type="text" name="status_idm_2024" value="{{ $wilayah->status_idm_2024 }}" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Status IDM 2025</label>
                <input type="text" name="status_idm_2025" value="{{ $wilayah->status_idm_2025 }}" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Latitude</label>
                <input type="text" name="latitude" value="{{ $wilayah->latitude }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Longitude</label>
                <input type="text" name="longitude" value="{{ $wilayah->longitude }}" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Perbarui</button>
        <a href="{{ route('admin.wilayah.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
