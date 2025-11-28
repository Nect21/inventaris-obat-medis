<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class KategoriFactory extends Factory
{
    private $index = 0;
    
    private $kategoris = [
        ['nama' => 'Obat Tablet', 'deskripsi' => 'Obat dalam bentuk tablet dan kapsul'],
        ['nama' => 'Obat Cair', 'deskripsi' => 'Obat dalam bentuk sirup dan larutan'],
        ['nama' => 'Obat Injeksi', 'deskripsi' => 'Obat suntik dan infus'],
        ['nama' => 'Obat Salep', 'deskripsi' => 'Obat topikal untuk kulit'],
        ['nama' => 'Alat Diagnostik', 'deskripsi' => 'Alat untuk pemeriksaan medis'],
        ['nama' => 'Alat Bedah', 'deskripsi' => 'Instrumen bedah dan operasi'],
        ['nama' => 'Alat Pelindung Diri', 'deskripsi' => 'APD untuk tenaga medis'],
        ['nama' => 'Alat Laboratorium', 'deskripsi' => 'Peralatan laboratorium medis'],
    ];

    public function definition(): array
    {
        static $counter = 0;
        $kategori = $this->kategoris[$counter % count($this->kategoris)];
        $counter++;

        return [
            'nama_kategori' => $kategori['nama'],
            'deskripsi' => $kategori['deskripsi'],
        ];
    }
}