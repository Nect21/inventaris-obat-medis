<?php

namespace Database\Factories;

use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    public function definition(): array
    {
        static $counter = 0;
        
        $items = [
            // OBAT TABLET
            ['kode' => 'OBT-001', 'nama' => 'Paracetamol 500mg', 'jenis' => 'obat', 'satuan' => 'Strip', 'kategori' => 1],
            ['kode' => 'OBT-002', 'nama' => 'Amoxicillin 500mg', 'jenis' => 'obat', 'satuan' => 'Strip', 'kategori' => 1],
            ['kode' => 'OBT-003', 'nama' => 'Omeprazole 20mg', 'jenis' => 'obat', 'satuan' => 'Strip', 'kategori' => 1],
            ['kode' => 'OBT-004', 'nama' => 'Cetirizine 10mg', 'jenis' => 'obat', 'satuan' => 'Strip', 'kategori' => 1],
            ['kode' => 'OBT-005', 'nama' => 'Metformin 500mg', 'jenis' => 'obat', 'satuan' => 'Strip', 'kategori' => 1],
            ['kode' => 'OBT-006', 'nama' => 'Amlodipine 5mg', 'jenis' => 'obat', 'satuan' => 'Strip', 'kategori' => 1],
            ['kode' => 'OBT-007', 'nama' => 'Ciprofloxacin 500mg', 'jenis' => 'obat', 'satuan' => 'Strip', 'kategori' => 1],
            ['kode' => 'OBT-008', 'nama' => 'Dexamethasone 0.5mg', 'jenis' => 'obat', 'satuan' => 'Strip', 'kategori' => 1],
            ['kode' => 'OBT-009', 'nama' => 'Ibuprofen 400mg', 'jenis' => 'obat', 'satuan' => 'Strip', 'kategori' => 1],
            ['kode' => 'OBT-010', 'nama' => 'Vitamin B Complex', 'jenis' => 'obat', 'satuan' => 'Strip', 'kategori' => 1],
            
            // OBAT CAIR
            ['kode' => 'OBT-011', 'nama' => 'OBH Sirup 100ml', 'jenis' => 'obat', 'satuan' => 'Botol', 'kategori' => 2],
            ['kode' => 'OBT-012', 'nama' => 'Ambroxol Sirup 60ml', 'jenis' => 'obat', 'satuan' => 'Botol', 'kategori' => 2],
            ['kode' => 'OBT-013', 'nama' => 'Paracetamol Sirup 60ml', 'jenis' => 'obat', 'satuan' => 'Botol', 'kategori' => 2],
            ['kode' => 'OBT-014', 'nama' => 'Antasida Sirup 100ml', 'jenis' => 'obat', 'satuan' => 'Botol', 'kategori' => 2],
            ['kode' => 'OBT-015', 'nama' => 'Vitamin C Sirup 60ml', 'jenis' => 'obat', 'satuan' => 'Botol', 'kategori' => 2],
            
            // OBAT INJEKSI
            ['kode' => 'OBT-016', 'nama' => 'NaCl 0.9% 500ml', 'jenis' => 'obat', 'satuan' => 'Botol', 'kategori' => 3],
            ['kode' => 'OBT-017', 'nama' => 'RL (Ringer Laktat) 500ml', 'jenis' => 'obat', 'satuan' => 'Botol', 'kategori' => 3],
            ['kode' => 'OBT-018', 'nama' => 'Dextrose 5% 500ml', 'jenis' => 'obat', 'satuan' => 'Botol', 'kategori' => 3],
            ['kode' => 'OBT-019', 'nama' => 'Ceftriaxone Injeksi 1g', 'jenis' => 'obat', 'satuan' => 'Vial', 'kategori' => 3],
            ['kode' => 'OBT-020', 'nama' => 'Ketorolac Injeksi 30mg', 'jenis' => 'obat', 'satuan' => 'Ampul', 'kategori' => 3],
            
            // OBAT SALEP
            ['kode' => 'OBT-021', 'nama' => 'Salep Kulit 2-4 15g', 'jenis' => 'obat', 'satuan' => 'Tube', 'kategori' => 4],
            ['kode' => 'OBT-022', 'nama' => 'Betadine Salep 10g', 'jenis' => 'obat', 'satuan' => 'Tube', 'kategori' => 4],
            ['kode' => 'OBT-023', 'nama' => 'Acyclovir Cream 5g', 'jenis' => 'obat', 'satuan' => 'Tube', 'kategori' => 4],
            ['kode' => 'OBT-024', 'nama' => 'Gentamicin Salep 5g', 'jenis' => 'obat', 'satuan' => 'Tube', 'kategori' => 4],
            ['kode' => 'OBT-025', 'nama' => 'Hydrocortisone Cream 5g', 'jenis' => 'obat', 'satuan' => 'Tube', 'kategori' => 4],
            
            // ALAT DIAGNOSTIK
            ['kode' => 'ALT-001', 'nama' => 'Tensimeter Digital', 'jenis' => 'alat_medis', 'satuan' => 'Unit', 'kategori' => 5],
            ['kode' => 'ALT-002', 'nama' => 'Termometer Digital', 'jenis' => 'alat_medis', 'satuan' => 'Unit', 'kategori' => 5],
            ['kode' => 'ALT-003', 'nama' => 'Stetoskop', 'jenis' => 'alat_medis', 'satuan' => 'Unit', 'kategori' => 5],
            ['kode' => 'ALT-004', 'nama' => 'Glucometer', 'jenis' => 'alat_medis', 'satuan' => 'Unit', 'kategori' => 5],
            ['kode' => 'ALT-005', 'nama' => 'Pulse Oximeter', 'jenis' => 'alat_medis', 'satuan' => 'Unit', 'kategori' => 5],
            
            // ALAT BEDAH
            ['kode' => 'ALT-006', 'nama' => 'Gunting Bedah', 'jenis' => 'alat_medis', 'satuan' => 'Unit', 'kategori' => 6],
            ['kode' => 'ALT-007', 'nama' => 'Pinset Bedah', 'jenis' => 'alat_medis', 'satuan' => 'Unit', 'kategori' => 6],
            ['kode' => 'ALT-008', 'nama' => 'Scalpel Handle', 'jenis' => 'alat_medis', 'satuan' => 'Unit', 'kategori' => 6],
            ['kode' => 'ALT-009', 'nama' => 'Surgical Blade No.15', 'jenis' => 'alat_medis', 'satuan' => 'Box', 'kategori' => 6],
            ['kode' => 'ALT-010', 'nama' => 'Benang Jahit 3-0', 'jenis' => 'alat_medis', 'satuan' => 'Box', 'kategori' => 6],
            
            // APD
            ['kode' => 'ALT-011', 'nama' => 'Masker Bedah 3ply', 'jenis' => 'alat_medis', 'satuan' => 'Box', 'kategori' => 7],
            ['kode' => 'ALT-012', 'nama' => 'Sarung Tangan Steril M', 'jenis' => 'alat_medis', 'satuan' => 'Box', 'kategori' => 7],
            ['kode' => 'ALT-013', 'nama' => 'Sarung Tangan Steril L', 'jenis' => 'alat_medis', 'satuan' => 'Box', 'kategori' => 7],
            ['kode' => 'ALT-014', 'nama' => 'Baju Hazmat', 'jenis' => 'alat_medis', 'satuan' => 'Pcs', 'kategori' => 7],
            ['kode' => 'ALT-015', 'nama' => 'Face Shield', 'jenis' => 'alat_medis', 'satuan' => 'Pcs', 'kategori' => 7],
            
            // ALAT LAB
            ['kode' => 'ALT-016', 'nama' => 'Tabung Reaksi', 'jenis' => 'alat_medis', 'satuan' => 'Box', 'kategori' => 8],
            ['kode' => 'ALT-017', 'nama' => 'Pipet Tetes', 'jenis' => 'alat_medis', 'satuan' => 'Box', 'kategori' => 8],
            ['kode' => 'ALT-018', 'nama' => 'Mikroskop Binokuler', 'jenis' => 'alat_medis', 'satuan' => 'Unit', 'kategori' => 8],
            ['kode' => 'ALT-019', 'nama' => 'Centrifuge Mini', 'jenis' => 'alat_medis', 'satuan' => 'Unit', 'kategori' => 8],
            ['kode' => 'ALT-020', 'nama' => 'Test Strip Glucose', 'jenis' => 'alat_medis', 'satuan' => 'Box', 'kategori' => 8],
        ];

        $item = $items[$counter % count($items)];
        $counter++;

        return [
            'kode_item' => $item['kode'],
            'nama_item' => $item['nama'],
            'kategori_id' => $item['kategori'],
            'jenis' => $item['jenis'],
            'satuan' => $item['satuan'],
            'stok' => rand(50, 500),
            'stok_minimal' => rand(10, 50),
            'tanggal_kadaluarsa' => $item['jenis'] == 'obat' ? now()->addMonths(rand(6, 36)) : null,
            'deskripsi' => 'Deskripsi untuk ' . $item['nama'],
        ];
    }
}