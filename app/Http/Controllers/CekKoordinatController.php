<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CekKoordinatController extends Controller
{
    public function index()
    {
        $provinsi = DB::table('wilayah')
            ->select('provinsi')
            ->groupBy('provinsi')
            ->orderBy('provinsi')
            ->get();

        return view('cek-koordinat', compact('provinsi'));
    }

    public function getKabupaten(Request $r)
    {
        return DB::table('wilayah')
            ->select('kabupaten')
            ->where('provinsi', $r->provinsi)
            ->groupBy('kabupaten')
            ->orderBy('kabupaten')
            ->get();
    }

    public function getKecamatan(Request $r)
    {
        return DB::table('wilayah')
            ->select('kecamatan')
            ->where('kabupaten', $r->kabupaten)
            ->groupBy('kecamatan')
            ->orderBy('kecamatan')
            ->get();
    }

    public function getDesa(Request $r)
    {
        return DB::table('wilayah')
            ->select('desa')
            ->where('kecamatan', $r->kecamatan)
            ->groupBy('desa')
            ->orderBy('desa')
            ->get();
    }

    public function getJson(Request $r)
    {
        $query = DB::table('wilayah');

        if ($r->provinsi)   $query->where('provinsi', $r->provinsi);
        if ($r->kabupaten)  $query->where('kabupaten', $r->kabupaten);
        if ($r->kecamatan)  $query->where('kecamatan', $r->kecamatan);
        if ($r->desa)       $query->where('desa', $r->desa);
        if ($r->status_idm_2024) $query->where('status_idm_2024', $r->status_idm_2024);
        if ($r->status_idm_2025) $query->where('status_idm_2025', $r->status_idm_2025);

        return $query->get();
    }

    public function detail($id)
    {
        return DB::table('wilayah')->where('id', $id)->first();
    }
}
