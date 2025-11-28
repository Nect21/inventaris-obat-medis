<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_transaksi', 'item_id', 'jumlah', 
        'tanggal_keluar', 'tujuan', 'keterangan', 'user_id'
    ];

    protected $casts = [
        'tanggal_keluar' => 'date'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}