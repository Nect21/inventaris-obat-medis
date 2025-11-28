<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Schema::create('items', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });
        Schema::create('items', function (Blueprint $table) {
        $table->id();
        $table->string('kode_item')->unique();
        $table->string('nama_item');
        $table->foreignId('kategori_id')->constrained('kategoris')->onDelete('cascade');
        $table->enum('jenis', ['obat', 'alat_medis']);
        $table->string('satuan');
        $table->integer('stok')->default(0);
        $table->integer('stok_minimal')->default(10);
        $table->date('tanggal_kadaluarsa')->nullable();
        $table->text('deskripsi')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
