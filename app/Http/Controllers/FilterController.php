<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FilterController extends Controller
{
    public function kabupaten(Request $r)
    {
        return DB::table('wilayah')
            ->where('provinsi', $r->provinsi)
            ->select('kabupaten')
            ->groupBy('kabupaten')
            ->get();
    }

    public function kecamatan(Request $r)
    {
        return DB::table('wilayah')
            ->where('kabupaten', $r->kabupaten)
            ->select('kecamatan')
            ->groupBy('kecamatan')
            ->get();
    }

    public function desa(Request $r)
    {
        return DB::table('wilayah')
            ->where('kecamatan', $r->kecamatan)
            ->select('desa')
            ->groupBy('desa')
            ->get();
    }
}
