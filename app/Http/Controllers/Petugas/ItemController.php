<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('kategori');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama_item', 'like', '%'.$request->search.'%')
                  ->orWhere('kode_item', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $items = $query->latest()->paginate(15)->withQueryString();
        $kategoris = Kategori::all();

        return view('petugas.items.index', compact('items', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        $kodeItem = 'ITM-' . date('Ymd') . '-' . str_pad(Item::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT);
        
        return view('petugas.items.create', compact('kategoris', 'kodeItem'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_item' => 'required|unique:items,kode_item',
            'nama_item' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'jenis' => 'required|in:obat,alat_medis',
            'satuan' => 'required|string|max:50',
            'stok_minimal' => 'required|integer|min:0',
            'tanggal_kadaluarsa' => 'nullable|date|after:today',
            'deskripsi' => 'nullable|string'
        ]);

        Item::create($request->all());

        return redirect()->route('petugas.items.index')
                        ->with('success', 'Item berhasil ditambahkan!');
    }

    public function show(Item $item)
    {
        $item->load('kategori', 'barangMasuks.user', 'barangKeluars.user');
        
        $riwayatMasuk = $item->barangMasuks()->latest()->take(10)->get();
        $riwayatKeluar = $item->barangKeluars()->latest()->take(10)->get();
        
        return view('petugas.items.show', compact('item', 'riwayatMasuk', 'riwayatKeluar'));
    }

    public function edit(Item $item)
    {
        $kategoris = Kategori::all();
        return view('petugas.items.edit', compact('item', 'kategoris'));
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'kode_item' => 'required|unique:items,kode_item,'.$item->id,
            'nama_item' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'jenis' => 'required|in:obat,alat_medis',
            'satuan' => 'required|string|max:50',
            'stok_minimal' => 'required|integer|min:0',
            'tanggal_kadaluarsa' => 'nullable|date|after:today',
            'deskripsi' => 'nullable|string'
        ]);

        // Tidak update stok di sini, stok diupdate via transaksi
        $item->update($request->except('stok'));

        return redirect()->route('petugas.items.index')
                        ->with('success', 'Item berhasil diupdate!');
    }

    public function destroy(Item $item)
    {
        if ($item->barangMasuks()->count() > 0 || $item->barangKeluars()->count() > 0) {
            return redirect()->route('petugas.items.index')
                           ->with('error', 'Item tidak dapat dihapus karena memiliki riwayat transaksi!');
        }

        $item->delete();
        
        return redirect()->route('petugas.items.index')
                        ->with('success', 'Item berhasil dihapus!');
    }
}