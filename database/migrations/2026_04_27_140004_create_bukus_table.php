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
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_buku_id')->constrained('kategori_bukus')->onDelete('cascade');
            $table->string('judul_buku');
            $table->string('penulis_buku');
            $table->string('publisher_buku');
            $table->integer('tahun_rilis_buku');
            $table->integer('stok_buku');
            $table->unsignedBigInteger('harga_buku')->default(0);
            $table->text('deskripsi_buku');
            $table->string('cover_buku')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};
