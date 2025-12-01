<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetugasTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_can_access_items_index()
    {
        $petugas = User::factory()->create(['role' => 'petugas']);

        $response = $this->actingAs($petugas)->get(route('petugas.items.index'));

        $response->assertStatus(200);
    }

    public function test_petugas_can_create_item()
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $kategori = Kategori::factory()->create();

        $response = $this->actingAs($petugas)->post(route('petugas.items.store'), [
            'kode_item' => 'TEST-001',
            'nama_item' => 'Test Item',
            'kategori_id' => $kategori->id,
            'jenis' => 'obat',
            'satuan' => 'Strip',
            'stok' => 100,
            'stok_minimal' => 10,
            'tanggal_kadaluarsa' => now()->addYear()->format('Y-m-d'),
            'deskripsi' => 'Test Description',
        ]);

        $response->assertRedirect(route('petugas.items.index'));
        $this->assertDatabaseHas('items', ['kode_item' => 'TEST-001']);
    }

    public function test_petugas_can_create_barang_masuk()
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $kategori = Kategori::factory()->create();
        $item = Item::factory()->create(['kategori_id' => $kategori->id]);

        $response = $this->actingAs($petugas)->post(route('petugas.barang-masuk.store'), [
            'kode_transaksi' => 'BM-TEST-001',
            'item_id' => $item->id,
            'jumlah' => 50,
            'tanggal_masuk' => now()->format('Y-m-d'),
            'keterangan' => 'Restock',
        ]);

        $response->assertRedirect(route('petugas.barang-masuk.index'));
        $this->assertDatabaseHas('barang_masuks', [
            'kode_transaksi' => 'BM-TEST-001',
            'item_id' => $item->id,
            'jumlah' => 50,
        ]);
        
        // Verify stock increased
        $this->assertEquals($item->stok + 50, $item->fresh()->stok);
    }

    public function test_petugas_can_create_barang_keluar()
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $kategori = Kategori::factory()->create();
        $item = Item::factory()->create(['kategori_id' => $kategori->id, 'stok' => 100]);

        $response = $this->actingAs($petugas)->post(route('petugas.barang-keluar.store'), [
            'kode_transaksi' => 'BK-TEST-001',
            'item_id' => $item->id,
            'jumlah' => 20,
            'tanggal_keluar' => now()->format('Y-m-d'),
            'keterangan' => 'Sold',
        ]);

        $response->assertRedirect(route('petugas.barang-keluar.index'));
        $this->assertDatabaseHas('barang_keluars', [
            'kode_transaksi' => 'BK-TEST-001',
            'item_id' => $item->id,
            'jumlah' => 20,
        ]);

        // Verify stock decreased
        $this->assertEquals(80, $item->fresh()->stok);
    }
}
