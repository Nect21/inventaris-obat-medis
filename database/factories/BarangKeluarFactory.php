<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BarangKeluarFactory extends Factory
{
    public function definition(): array
    {
        static $counter = 1;
        
        $tujuan = [
            'Ruang IGD',
            'Ruang Rawat Inap',
            'Ruang Operasi',
            'Poliklinik Umum',
            'Poliklinik Gigi',
            'Laboratorium',
            'Ruang ICU',
            'Ruang Bersalin',
            'Farmasi',
            'Instalasi Gawat Darurat'
        ];

        $kode = 'BK-' . date('Ymd') . '-' . str_pad($counter, 4, '0', STR_PAD_LEFT);
        $counter++;

        return [
            'kode_transaksi' => $kode,
            'item_id' => Item::inRandomOrder()->first()->id,
            'jumlah' => rand(5, 50),
            'tanggal_keluar' => fake()->dateTimeBetween('-6 months', 'now'),
            'tujuan' => fake()->randomElement($tujuan),
            'keterangan' => fake()->optional()->sentence(),
            'user_id' => User::where('role', 'petugas')->inRandomOrder()->first()->id ?? 2,
        ];
    }
}