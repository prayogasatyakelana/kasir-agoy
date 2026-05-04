<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPendapatan = Transaction::sum('total_harga');
        $totalProduk = Product::count();
        $totalTransaksi = Transaction::count();
        $totalPetugas = User::count();

        $transaksiTerakhir = Transaction::orderBy('created_at', 'desc')->take(5)->get();
        $stokMenipis = Product::where('stok', '<', 10)->orderBy('stok', 'asc')->take(5)->get();

        return view('dashboard', compact(
            'totalPendapatan', 'totalProduk', 'totalTransaksi', 'totalPetugas', 
            'transaksiTerakhir', 'stokMenipis'
        ));
    }
}
