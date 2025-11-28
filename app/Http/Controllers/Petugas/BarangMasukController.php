<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\BarangMasuk;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangMasuk::with('item.kategori', 'user');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('kode_transaksi', 'like', '%'.$request->search.'%')
                  ->orWhereHas('item', function($q2) use ($request) {
                      $q2->where('nama_item', 'like', '%'.$request->search.'%');
                  });
            });
        }

        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('tanggal_masuk', [$request->tanggal_dari, $request->tanggal_sampai]);
        }

        $barangMasuks = $query->latest()->paginate(15)->withQueryString();

        return view('petugas.barang-masuk.index', compact('barangMasuks'));
    }

    public function create()
    {
        $items = Item::with('kategori')->get();
        $kodeTransaksi = 'BM-' . date('Ymd') . '-' . str_pad(BarangMasuk::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
        
        return view('petugas.barang-masuk.create', compact('items', 'kodeTransaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_transaksi' => 'required|unique:barang_masuks,kode_transaksi',
            'item_id' => 'required|exists:items,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_masuk' => 'required|date',
            'supplier' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            // Simpan transaksi barang masuk
            BarangMasuk::create([
                'kode_transaksi' => $request->kode_transaksi,
                'item_id' => $request->item_id,
                'jumlah' => $request->jumlah,
                'tanggal_masuk' => $request->tanggal_masuk,
                'supplier' => $request->supplier,
                'keterangan' => $request->keterangan,
                'user_id' => auth()->id()
            ]);

            // Update stok item
            $item = Item::find($request->item_id);
            $item->increment('stok', $request->jumlah);

            DB::commit();

            return redirect()->route('petugas.barang-masuk.index')
                           ->with('success', 'Barang masuk berhasil ditambahkan dan stok telah diupdate!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(BarangMasuk $barangMasuk)
    {
        $barangMasuk->load('item.kategori', 'user');
        return view('petugas.barang-masuk.show', compact('barangMasuk'));
    }

    public function destroy(BarangMasuk $barangMasuk)
    {
        DB::beginTransaction();
        try {
            // Kurangi stok item
            $item = Item::find($barangMasuk->item_id);
            
            if ($item->stok < $barangMasuk->jumlah) {
                return back()->with('error', 'Tidak dapat menghapus transaksi. Stok tidak mencukupi!');
            }
            
            $item->decrement('stok', $barangMasuk->jumlah);

            // Hapus transaksi
            $barangMasuk->delete();

            DB::commit();

            return redirect()->route('petugas.barang-masuk.index')
                           ->with('success', 'Transaksi berhasil dihapus dan stok telah diupdate!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}