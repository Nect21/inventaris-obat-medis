<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_item', 'nama_item', 'kategori_id', 'jenis', 
        'satuan', 'stok', 'stok_minimal', 'tanggal_kadaluarsa', 'deskripsi'
    ];

    protected $casts = [
        'tanggal_kadaluarsa' => 'date'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function barangMasuks()
    {
        return $this->hasMany(BarangMasuk::class);
    }

    public function barangKeluars()
    {
        return $this->hasMany(BarangKeluar::class);
    }

    public function isStokMinimal()
    {
        return $this->stok <= $this->stok_minimal;
    }

    public function isKadaluarsa()
    {
        if (!$this->tanggal_kadaluarsa) return false;
        return $this->tanggal_kadaluarsa->lte(now()->addMonths(3));
    }
}