<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::create('order_items', function (Blueprint $table) {
      $table->id();
      $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
      $table->foreignId('buku_id')->constrained('bukus')->onDelete('cascade');
      $table->string('judul_buku');
      $table->unsignedInteger('quantity');
      $table->unsignedBigInteger('unit_price')->default(0);
      $table->unsignedBigInteger('total_price')->default(0);
      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('order_items');
  }
};
