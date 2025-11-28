<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // LAPORAN STOK
        $items = Item::with('kategori')
                    ->when($request->kategori_id, function($query) use ($request) {
                        return $query->where('kategori_id', $request->kategori_id);
                    })
                    ->when($request->jenis, function($query) use ($request) {
                        return $query->where('jenis', $request->jenis);
                    })
                    ->latest()
                    ->paginate(15);

        // LAPORAN TRANSAKSI
        $tanggalDari = $request->tanggal_dari ?? now()->startOfMonth()->format('Y-m-d');
        $tanggalSampai = $request->tanggal_sampai ?? now()->format('Y-m-d');

        $barangMasuks = BarangMasuk::with('item', 'user')
                                   ->whereBetween('tanggal_masuk', [$tanggalDari, $tanggalSampai])
                                   ->latest()
                                   ->get();

        $barangKeluars = BarangKeluar::with('item', 'user')
                                     ->whereBetween('tanggal_keluar', [$tanggalDari, $tanggalSampai])
                                     ->latest()
                                     ->get();

        $totalMasuk = $barangMasuks->sum('jumlah');
        $totalKeluar = $barangKeluars->sum('jumlah');

        $kategoris = \App\Models\Kategori::all();

        return view('admin.laporan.index', compact(
            'items', 
            'barangMasuks', 
            'barangKeluars',
            'totalMasuk',
            'totalKeluar',
            'tanggalDari',
            'tanggalSampai',
            'kategoris'
        ));
    }

    public function exportStok()
    {
        $items = Item::with('kategori')->get();
        
        $csv = "Kode Item,Nama Item,Kategori,Jenis,Satuan,Stok,Stok Minimal,Tanggal Kadaluarsa\n";
        
        foreach ($items as $item) {
            $csv .= "\"{$item->kode_item}\",";
            $csv .= "\"{$item->nama_item}\",";
            $csv .= "\"{$item->kategori->nama_kategori}\",";
            $csv .= "\"{$item->jenis}\",";
            $csv .= "\"{$item->satuan}\",";
            $csv .= "\"{$item->stok}\",";
            $csv .= "\"{$item->stok_minimal}\",";
            $csv .= "\"" . ($item->tanggal_kadaluarsa ? $item->tanggal_kadaluarsa->format('d/m/Y') : '-') . "\"\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="laporan-stok-' . now()->format('Y-m-d') . '.csv"',
        ]);
    }

    public function exportTransaksi(Request $request)
    {
        $tanggalDari = $request->tanggal_dari ?? now()->startOfMonth()->format('Y-m-d');
        $tanggalSampai = $request->tanggal_sampai ?? now()->format('Y-m-d');

        $barangMasuks = BarangMasuk::with('item', 'user')
                                   ->whereBetween('tanggal_masuk', [$tanggalDari, $tanggalSampai])
                                   ->get();

        $barangKeluars = BarangKeluar::with('item', 'user')
                                     ->whereBetween('tanggal_keluar', [$tanggalDari, $tanggalSampai])
                                     ->get();

        $csv = "LAPORAN BARANG MASUK\n";
        $csv .= "Kode Transaksi,Tanggal,Item,Jumlah,Supplier,Petugas\n";
        
        foreach ($barangMasuks as $bm) {
            $csv .= "\"{$bm->kode_transaksi}\",";
            $csv .= "\"{$bm->tanggal_masuk->format('d/m/Y')}\",";
            $csv .= "\"{$bm->item->nama_item}\",";
            $csv .= "\"{$bm->jumlah}\",";
            $csv .= "\"{$bm->supplier}\",";
            $csv .= "\"{$bm->user->name}\"\n";
        }

        $csv .= "\n\nLAPORAN BARANG KELUAR\n";
        $csv .= "Kode Transaksi,Tanggal,Item,Jumlah,Tujuan,Petugas\n";
        
        foreach ($barangKeluars as $bk) {
            $csv .= "\"{$bk->kode_transaksi}\",";
            $csv .= "\"{$bk->tanggal_keluar->format('d/m/Y')}\",";
            $csv .= "\"{$bk->item->nama_item}\",";
            $csv .= "\"{$bk->jumlah}\",";
            $csv .= "\"{$bk->tujuan}\",";
            $csv .= "\"{$bk->user->name}\"\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="laporan-transaksi-' . now()->format('Y-m-d') . '.csv"',
        ]);
    }
}