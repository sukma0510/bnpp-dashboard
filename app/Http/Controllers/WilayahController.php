<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class WilayahController extends Controller
{
    // ========================
    // BERANDA
    // ========================
    public function beranda()
    {
        $provinsi = DB::table('wilayah')
            ->select('provinsi')
            ->groupBy('provinsi')
            ->orderBy('provinsi')
            ->get();

        return view('beranda', compact('provinsi'));
    }

    // ========================
    // JSON UNTUK MAP
    // ========================
    public function json(Request $r)
    {
        $q = DB::table('wilayah');

        if ($r->provinsi)   $q->where('provinsi', $r->provinsi);
        if ($r->kabupaten)  $q->where('kabupaten', $r->kabupaten);
        if ($r->kecamatan)  $q->where('kecamatan', $r->kecamatan);
        if ($r->desa)       $q->where('desa', $r->desa);

        if ($r->status_idm_2024) $q->where('status_idm_2024', $r->status_idm_2024);
        if ($r->status_idm_2025) $q->where('status_idm_2025', $r->status_idm_2025);

        return $q->select(
            'id',
            'provinsi',
            'kabupaten',
            'kecamatan',
            'desa',
            'latitude',
            'longitude',
            'status_idm_2024',
            'status_idm_2025',
            'kpp_ppkp',
            'kode3'
        )->get();
    }

    // ========================
    // DETAIL
    // ========================
    public function detail($id)
    {
        return DB::table('wilayah')->where('id', $id)->first();
    }

    // ========================
    // FILTER BERANTAI
    // ========================
    public function filterKabupaten(Request $r)
    {
        return DB::table('wilayah')
            ->select('kabupaten')
            ->where('provinsi', $r->provinsi)
            ->groupBy('kabupaten')
            ->orderBy('kabupaten')
            ->get();
    }

    public function filterKecamatan(Request $r)
    {
        return DB::table('wilayah')
            ->select('kecamatan')
            ->where('kabupaten', $r->kabupaten)
            ->groupBy('kecamatan')
            ->orderBy('kecamatan')
            ->get();
    }

    public function filterDesa(Request $r)
    {
        return DB::table('wilayah')
            ->select('desa')
            ->where('kecamatan', $r->kecamatan)
            ->groupBy('desa')
            ->orderBy('desa')
            ->get();
    }
}
