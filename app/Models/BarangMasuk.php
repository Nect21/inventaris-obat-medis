<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_transaksi', 'item_id', 'jumlah', 
        'tanggal_masuk', 'supplier', 'keterangan', 'user_id'
    ];

    protected $casts = [
        'tanggal_masuk' => 'date'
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