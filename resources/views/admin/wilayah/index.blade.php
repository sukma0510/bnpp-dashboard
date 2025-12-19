@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">📍 Data Wilayah</h3>

    <a href="{{ route('admin.wilayah.create') }}" class="btn btn-primary mb-3">+ Tambah Wilayah</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Provinsi</th>
                <th>Kabupaten</th>
                <th>Kecamatan</th>
                <th>Desa</th>
                <th>IDM 2024</th>
                <th>IDM 2025</th>
                <th>Latitude</th>
                <th>Longitude</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($wilayah as $w)
                <tr>
                    <td>{{ $w->id }}</td>
                    <td>{{ $w->provinsi }}</td>
                    <td>{{ $w->kabupaten }}</td>
                    <td>{{ $w->kecamatan }}</td>
                    <td>{{ $w->desa }}</td>
                    <td>{{ $w->status_idm_2024 }}</td>
                    <td>{{ $w->status_idm_2025 }}</td>
                    <td>{{ $w->latitude }}</td>
                    <td>{{ $w->longitude }}</td>
                    <td>
                        <a href="{{ route('admin.wilayah.edit', $w->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.wilayah.destroy', $w->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
