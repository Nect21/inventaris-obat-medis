<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\BarangKeluar;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangKeluar::with('item.kategori', 'user');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('kode_transaksi', 'like', '%'.$request->search.'%')
                  ->orWhereHas('item', function($q2) use ($request) {
                      $q2->where('nama_item', 'like', '%'.$request->search.'%');
                  });
            });
        }

        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('tanggal_keluar', [$request->tanggal_dari, $request->tanggal_sampai]);
        }

        $barangKeluars = $query->latest()->paginate(15)->withQueryString();

        return view('petugas.barang-keluar.index', compact('barangKeluars'));
    }

    public function create()
    {
        $items = Item::with('kategori')->where('stok', '>', 0)->get();
        $kodeTransaksi = 'BK-' . date('Ymd') . '-' . str_pad(BarangKeluar::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
        
        return view('petugas.barang-keluar.create', compact('items', 'kodeTransaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_transaksi' => 'required|unique:barang_keluars,kode_transaksi',
            'item_id' => 'required|exists:items,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_keluar' => 'required|date',
            'tujuan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            $item = Item::find($request->item_id);
            
            // Cek stok
            if ($item->stok < $request->jumlah) {
                return back()->withInput()->with('error', 'Stok tidak mencukupi! Stok tersedia: ' . $item->stok);
            }

            // Simpan transaksi barang keluar
            BarangKeluar::create([
                'kode_transaksi' => $request->kode_transaksi,
                'item_id' => $request->item_id,
                'jumlah' => $request->jumlah,
                'tanggal_keluar' => $request->tanggal_keluar,
                'tujuan' => $request->tujuan,
                'keterangan' => $request->keterangan,
                'user_id' => auth()->id()
            ]);

            // Update stok item
            $item->decrement('stok', $request->jumlah);

            DB::commit();

            return redirect()->route('petugas.barang-keluar.index')
                           ->with('success', 'Barang keluar berhasil ditambahkan dan stok telah diupdate!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(BarangKeluar $barangKeluar)
    {
        $barangKeluar->load('item.kategori', 'user');
        return view('petugas.barang-keluar.show', compact('barangKeluar'));
    }

    public function destroy(BarangKeluar $barangKeluar)
    {
        DB::beginTransaction();
        try {
            // Kembalikan stok item
            $item = Item::find($barangKeluar->item_id);
            $item->increment('stok', $barangKeluar->jumlah);

            // Hapus transaksi
            $barangKeluar->delete();

            DB::commit();

            return redirect()->route('petugas.barang-keluar.index')
                           ->with('success', 'Transaksi berhasil dihapus dan stok telah dikembalikan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}