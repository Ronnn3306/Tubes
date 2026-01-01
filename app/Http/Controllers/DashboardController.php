<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DonasiUang;
use App\Models\Jasa;

class DashboardController extends Controller
{
    public function index()
    {
        // ambil barang terbaru
        $barangs = Barang::latest()->take(8)->get();

        // jumlah barang
        $jumlahBarang = Barang::count();

        // total donasi uang
        $totalUang = DonasiUang::sum('jumlah');

        // jumlah jasa
        $jumlahJasa = Jasa::count();

        return view('dashboard', compact(
            'barangs',
            'jumlahBarang', 
            'totalUang',
            'jumlahJasa'
        ));
    }
}
