<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BarangMasukFactory extends Factory
{
    public function definition(): array
    {
        static $counter = 1;
        
        $suppliers = [
            'PT Kimia Farma', 
            'PT Kalbe Farma', 
            'PT Indofarma', 
            'PT Sanbe Farma',
            'PT Dexa Medica',
            'PT Tempo Scan Pacific',
            'PT Phapros',
            'CV Sumber Medika',
            'CV Anugrah Pharma',
            'Toko Alkes Sejahtera'
        ];

        $kode = 'BM-' . date('Ymd') . '-' . str_pad($counter, 4, '0', STR_PAD_LEFT);
        $counter++;

        return [
            'kode_transaksi' => $kode,
            'item_id' => Item::inRandomOrder()->first()->id,
            'jumlah' => rand(10, 100),
            'tanggal_masuk' => fake()->dateTimeBetween('-6 months', 'now'),
            'supplier' => fake()->randomElement($suppliers),
            'keterangan' => fake()->optional()->sentence(),
            'user_id' => User::where('role', 'petugas')->inRandomOrder()->first()->id ?? 2,
        ];
    }
}