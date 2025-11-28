@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="min-h-screen p-6 space-y-6">

    <!-- LAPORAN STOK -->
    <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">📊 Laporan Stok Item</h2>

        <!-- Filter -->
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                    <select name="kategori_id" class="block w-full mt-1 rounded-xl border-2 border-black text-[#111] bg-white focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Jenis</label>
                    <select name="jenis" class="block w-full mt-1 rounded-xl border-2 border-black text-[#111] bg-white focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Jenis</option>
                        <option value="obat" {{ request('jenis') == 'obat' ? 'selected' : '' }}>Obat</option>
                        <option value="alat_medis" {{ request('jenis') == 'alat_medis' ? 'selected' : '' }}>Alat Medis</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <x-primary-button type="submit" class="w-full">Filter</x-primary-button>
                </div>
                <div class="flex items-end">
                    <a href="{{ route('admin.laporan.export-stok') }}?{{ http_build_query(request()->query()) }}" class="w-full">
                       <x-secondary-button type="button" class="w-full">📥 Export CSV</x-secondary-button>
                    </a>
                </div>
            </div>
        </form>

        <!-- Table Stok -->
        <div class="overflow-x-auto">
            <table class="min-w-full text-left">
                <thead class="bg-gray-100 border-b-2 border-black">
                    <tr>
                        <th class="px-4 py-3 font-bold text-gray-700">Kode</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Nama Item</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Kategori</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Jenis</th>
                        <th class="px-4 py-3 text-center font-bold text-gray-700">Stok</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Satuan</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                    <tr class="border-b border-gray-300">
                        <td class="px-4 py-3 text-gray-900">{{ $item->kode_item }}</td>
                        <td class="px-4 py-3 font-semibold text-gray-900">{{ $item->nama_item }}</td>
                        <td class="px-4 py-3 text-gray-900">{{ $item->kategori->nama_kategori }}</td>
                        <td class="px-4 py-3">
                            <span class="px-3 py-1 rounded-lg border-2 border-black shadow-[2px_2px_0_#000] font-semibold
                                {{ $item->jenis === 'obat' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ ucfirst(str_replace('_', ' ', $item->jenis)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center font-bold text-gray-900">{{ $item->stok }}</td>
                        <td class="px-4 py-3 text-gray-900">{{ $item->satuan }}</td>
                        <td class="px-4 py-3">
                             @if($item->isStokMinimal())
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Stok Minimal
                                </span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Normal
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $items->links() }}
        </div>
    </div>

    <!-- LAPORAN TRANSAKSI -->
    <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">📈 Laporan Transaksi</h2>

        <!-- Filter Tanggal -->
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2 ml-2">Dari Tanggal</label>
                    <input type="date" name="tanggal_dari" value="{{ $tanggalDari }}" 
                           class="block w-full mt-1 rounded-xl border-2 border-black text-[#111] bg-white focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2 ml-2">Sampai Tanggal</label>
                    <input type="date" name="tanggal_sampai" value="{{ $tanggalSampai }}" 
                           class="block w-full mt-1 rounded-xl border-2 border-black text-[#111] bg-white focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex items-end">
                    <x-primary-button type="submit" class="w-full">Filter</x-primary-button>
                </div>
                <div class="flex items-end">
                    <a href="{{ route('admin.laporan.export-transaksi') }}?tanggal_dari={{ $tanggalDari }}&tanggal_sampai={{ $tanggalSampai }}" class="w-full">
                       <x-secondary-button type="button" class="w-full">📥 Export CSV</x-secondary-button>
                    </a>
                </div>
            </div>
        </form>

        <!-- Summary -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-green-100 p-4 rounded-lg border-2 border-black shadow-[3px_3px_0_#000]">
                <h3 class="text-lg font-bold text-green-800 mb-2">Total Barang Masuk</h3>
                <p class="text-3xl font-bold text-green-600">{{ number_format($totalMasuk) }}</p>
                <p class="text-sm text-green-700">{{ $barangMasuks->count() }} transaksi</p>
            </div>

            <div class="bg-red-100 p-4 rounded-lg border-2 border-black shadow-[3px_3px_0_#000]">
                <h3 class="text-lg font-bold text-red-800 mb-2">Total Barang Keluar</h3>
                <p class="text-3xl font-bold text-red-600">{{ number_format($totalKeluar) }}</p>
                <p class="text-sm text-red-700">{{ $barangKeluars->count() }} transaksi</p>
            </div>
        </div>

        <!-- Tabs -->
        <div x-data="{ tab: 'masuk' }" class="mt-6">
            <div class="border-b border-gray-200 mb-4">
                <nav class="-mb-px flex space-x-8">
                    <button @click="tab = 'masuk'" 
                            :class="tab === 'masuk' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Barang Masuk
                    </button>
                    <button @click="tab = 'keluar'" 
                            :class="tab === 'keluar' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Barang Keluar
                    </button>
                </nav>
            </div>

            <!-- Tab Barang Masuk -->
            <div x-show="tab === 'masuk'" class="overflow-x-auto">
                <table class="min-w-full text-left">
                    <thead class="bg-gray-100 border-b-2 border-black">
                        <tr>
                            <th class="px-4 py-3 font-bold text-gray-700">Tanggal</th>
                            <th class="px-4 py-3 font-bold text-gray-700">Kode</th>
                            <th class="px-4 py-3 font-bold text-gray-700">Item</th>
                            <th class="px-4 py-3 text-center font-bold text-gray-700">Jumlah</th>
                            <th class="px-4 py-3 font-bold text-gray-700">Supplier</th>
                            <th class="px-4 py-3 font-bold text-gray-700">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($barangMasuks as $bm)
                        <tr class="border-b border-gray-300">
                            <td class="px-4 py-3 text-gray-900">{{ $bm->tanggal_masuk->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-gray-900">{{ $bm->kode_transaksi }}</td>
                            <td class="px-4 py-3 text-gray-900">{{ $bm->item->nama_item }}</td>
                            <td class="px-4 py-3 text-center font-bold text-green-600">+{{ $bm->jumlah }}</td>
                            <td class="px-4 py-3 text-gray-900">{{ $bm->supplier ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-900">{{ $bm->user->name }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">Tidak ada transaksi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Tab Barang Keluar -->
            <div x-show="tab === 'keluar'" class="overflow-x-auto">
                <table class="min-w-full text-left">
                     <thead class="bg-gray-100 border-b-2 border-black">
                        <tr>
                            <th class="px-4 py-3 font-bold text-gray-700">Tanggal</th>
                            <th class="px-4 py-3 font-bold text-gray-700">Kode</th>
                            <th class="px-4 py-3 font-bold text-gray-700">Item</th>
                            <th class="px-4 py-3 text-center font-bold text-gray-700">Jumlah</th>
                            <th class="px-4 py-3 font-bold text-gray-700">Tujuan</th>
                            <th class="px-4 py-3 font-bold text-gray-700">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($barangKeluars as $bk)
                        <tr class="border-b border-gray-300">
                            <td class="px-4 py-3 text-gray-900">{{ $bk->tanggal_keluar->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-gray-900">{{ $bk->kode_transaksi }}</td>
                            <td class="px-4 py-3 text-gray-900">{{ $bk->item->nama_item }}</td>
                            <td class="px-4 py-3 text-center font-bold text-red-600">-{{ $bk->jumlah }}</td>
                            <td class="px-4 py-3 text-gray-900">{{ $bk->tujuan ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-900">{{ $bk->user->name }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">Tidak ada transaksi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection