<?php

namespace App\Http\Controllers;

use App\Models\KasMasuk;
use App\Models\KasKeluar;

class LaporanController extends Controller
{
    public function index()
    {
        $masuk  = KasMasuk::sum('jumlah');
        $keluar = KasKeluar::sum('jumlah');
        $saldo  = $masuk - $keluar;

        return view('laporan.index', compact('masuk','keluar','saldo'));
    }
}
