<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();
        $totalStok = Item::sum('stok');
        $itemKadaluarsa = Item::whereNotNull('tanggal_kadaluarsa')
                               ->where('tanggal_kadaluarsa', '<=', now()->addMonths(3))
                               ->where('tanggal_kadaluarsa', '>=', now())
                               ->count();
        $stokMinimal = Item::whereColumn('stok', '<=', 'stok_minimal')->count();
        
        $recentMasuk = BarangMasuk::with('item', 'user')
                                  ->latest()
                                  ->take(5)
                                  ->get();
        
        $recentKeluar = BarangKeluar::with('item', 'user')
                                    ->latest()
                                    ->take(5)
                                    ->get();

        $itemsKadaluarsa = Item::whereNotNull('tanggal_kadaluarsa')
                               ->where('tanggal_kadaluarsa', '<=', now()->addMonths(3))
                               ->where('tanggal_kadaluarsa', '>=', now())
                               ->with('kategori')
                               ->take(5)
                               ->get();

        $itemsStokMinimal = Item::whereColumn('stok', '<=', 'stok_minimal')
                                ->with('kategori')
                                ->take(5)
                                ->get();

        return view('dashboard', compact(
            'totalItems', 
            'totalStok', 
            'itemKadaluarsa', 
            'stokMinimal',
            'recentMasuk',
            'recentKeluar',
            'itemsKadaluarsa',
            'itemsStokMinimal'
        ));
    }
}