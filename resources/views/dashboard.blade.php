<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="p-6 bg-white">
        <p>Selamat datang Admin! 👋</p>

        <a href="{{ route('wilayah.index') }}" class="btn btn-success mt-3">Kelola Data Wilayah</a>
        <a href="{{ route('cek.koordinat') }}" class="btn btn-primary mt-3">Cek Koordinat Desa</a>
    </div>
</x-app-layout>

