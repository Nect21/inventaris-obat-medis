@extends('layouts.app')

@section('title', 'Selamat Datang')

@section('content')
<div class="min-h-screen bg-indigo-50 p-6 flex flex-col items-center justify-center">

    <div class="w-full max-w-4xl text-center">
        {{-- Header --}}
        <div class="bg-green-500 text-white p-8 rounded-xl border-2 border-black shadow-[6px_6px_0_#000] mb-8">
            <h1 class="text-4xl font-bold">Selamat Datang di Sistem Inventaris Obat</h1>
            <p class="mt-2 text-lg opacity-90">Solusi terpusat untuk mengelola stok obat dan alat medis Anda secara efisien.</p>
        </div>

        {{-- Main Content --}}
        <div class="bg-white p-8 rounded-xl border-2 border-black shadow-[6px_6px_0_#000] space-y-6">
            <h2 class="text-2xl font-semibold text-gray-800">Mengapa Menggunakan Sistem Ini?</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Sistem ini dirancang untuk memudahkan Anda dalam memantau ketersediaan, tanggal kadaluarsa, dan pergerakan stok. Lupakan pencatatan manual yang rumit dan beralih ke sistem digital yang terintegrasi.
            </p>

            <div class="grid md:grid-cols-3 gap-6 text-left pt-4">
                @php
                    $featureCard = "bg-gray-50 p-6 rounded-lg border-2 border-black shadow-[4px_4px_0_#000] transition-transform hover:scale-105";
                @endphp
                <div class="{{ $featureCard }}">
                    <h3 class="font-bold text-lg text-blue-600 mb-2">📊 Dashboard Informatif</h3>
                    <p class="text-sm text-gray-600">Dapatkan ringkasan stok, item yang akan kadaluarsa, dan stok minimal dalam satu tampilan.</p>
                </div>
                <div class="{{ $featureCard }}">
                    <h3 class="font-bold text-lg text-green-600 mb-2">🔄 Manajemen Transaksi</h3>
                    <p class="text-sm text-gray-600">Catat semua transaksi barang masuk dan keluar dengan mudah dan akurat.</p>
                </div>
                <div class="{{ $featureCard }}">
                    <h3 class="font-bold text-lg text-red-600 mb-2">🔔 Notifikasi Otomatis</h3>
                    <p class="text-sm text-gray-600">Terima peringatan untuk item yang mendekati kadaluarsa atau stok menipis.</p>
                </div>
            </div>

            {{-- Call to Action --}}
            <div class="pt-6">
                @guest
                    <p class="text-gray-700 mb-4">Silakan masuk untuk memulai atau daftar jika Anda belum memiliki akun.</p>
                    <div class="flex items-center justify-center gap-4">
                        <a href="{{ route('login') }}" class="inline-block px-8 py-3 bg-blue-600 text-white font-bold rounded-lg border-2 border-black shadow-[4px_4px_0_#000] hover:bg-blue-700 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-block px-8 py-3 bg-gray-200 text-gray-800 font-bold rounded-lg border-2 border-black shadow-[4px_4px_0_#000] hover:bg-gray-300 transition">
                            Daftar
                        </a>
                    </div>
                @endguest
                 @auth
                    <div class="flex items-center justify-center gap-4">
                        <a href="{{ route('dashboard') }}" class="inline-block px-8 py-3 bg-blue-600 text-white font-bold rounded-lg border-2 border-black shadow-[4px_4px_0_#000] hover:bg-blue-700 transition">
                            Dashboard
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection