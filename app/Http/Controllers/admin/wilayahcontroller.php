<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WilayahController extends Controller
{
    // ==========================
    // TAMPILAN BERANDA
    // ==========================
    public function beranda()
    {
        // Jika nanti ingin menambahkan card, tinggal kirim data ke view
        return view('beranda');
    }

    // ==========================
    // DETAIL PROVINSI (JSON)
    // ==========================
    public function detail($provinsi)
    {
        // Cek apakah provinsi ada dalam database
        $totalDesa = DB::table('wilayah')
            ->where('provinsi', $provinsi)
            ->count();

        return response()->json([
            'provinsi' => $provinsi,
            'total_desa' => $totalDesa
        ]);
    }
}
