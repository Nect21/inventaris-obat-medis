<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Item;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. BUAT USERS
        echo "Creating users...\n";
        User::create([
            'name' => 'Bimasena Adha Duanda',
            'email' => 'bima@inventaris.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Andrean Fahrizi',
            'email' => 'andre@inventaris.com',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas'
        ]);

        User::create([
            'name' => 'Rizky Maulana Fauzy',
            'email' => 'rizky@inventaris.com',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas'
        ]);

        // 2. BUAT KATEGORI (8 kategori)
        echo "Creating categories...\n";
        Kategori::factory(8)->create();

        // 3. BUAT ITEMS (45 items)
        echo "Creating items...\n";
        Item::factory(45)->create();

        // 4. BUAT BARANG MASUK (60 transaksi)
        echo "Creating barang masuk...\n";
        BarangMasuk::factory(60)->create()->each(function ($barangMasuk) {
            $item = Item::find($barangMasuk->item_id);
            $item->increment('stok', $barangMasuk->jumlah);
        });

        // 5. BUAT BARANG KELUAR (40 transaksi)
        echo "Creating barang keluar...\n";
        BarangKeluar::factory(40)->create()->each(function ($barangKeluar) {
            $item = Item::find($barangKeluar->item_id);
            if ($item->stok >= $barangKeluar->jumlah) {
                $item->decrement('stok', $barangKeluar->jumlah);
            } else {
                $barangKeluar->jumlah = $item->stok;
                $barangKeluar->save();
                $item->stok = 0;
                $item->save();
            }
        });

        echo "\n✅ Seeding completed successfully!\n";
        echo "=================================\n";
        echo "Total Users      : " . User::count() . "\n";
        echo "Total Kategori   : " . Kategori::count() . "\n";
        echo "Total Items      : " . Item::count() . "\n";
        echo "Total Brg Masuk  : " . BarangMasuk::count() . "\n";
        echo "Total Brg Keluar : " . BarangKeluar::count() . "\n";
        echo "=================================\n";
        echo "Login Admin    : admin@inventaris.com / admin123\n";
        echo "Login Petugas  : petugas@inventaris.com / petugas123\n";
    }
}