<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('wilayah')->insert([
            [
                'provinsi' => 'Jawa Barat',
                'kabupaten' => 'Bandung',
                'kecamatan' => 'Coblong',
                'desa' => 'Dago',
                'latitude' => -6.8901,
                'longitude' => 107.6107,
                'status_idm_2024' => 'Mandiri',
                'status_idm_2025' => 'Mandiri',
            ],
            [
                'provinsi' => 'Jawa Tengah',
                'kabupaten' => 'Semarang',
                'kecamatan' => 'Candisari',
                'desa' => 'Karanganyar',
                'latitude' => -6.992,
                'longitude' => 110.420,
                'status_idm_2024' => 'Maju',
                'status_idm_2025' => 'Mandiri',
            ],
            [
                'provinsi' => 'Banten',
                'kabupaten' => 'Serang',
                'kecamatan' => 'Cipocok Jaya',
                'desa' => 'Panancangan',
                'latitude' => -6.134,
                'longitude' => 106.149,
                'status_idm_2024' => 'Berkembang',
                'status_idm_2025' => 'Maju',
            ],
        ]);
    }
}

