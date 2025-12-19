<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wilayah extends Model
{
    use HasFactory;

    protected $table = 'wilayah'; // Nama tabel di database

    protected $fillable = [
        'provinsi',
        'kota',
        'kecamatan',
        'desa',
        'latitude',
        'longitude',
        'status_idm_2024',
        'status_idm_2025',
    ];
}
