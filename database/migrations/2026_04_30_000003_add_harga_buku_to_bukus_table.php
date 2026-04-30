<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    if (!Schema::hasColumn('bukus', 'harga_buku')) {
      Schema::table('bukus', function (Blueprint $table) {
        $table->unsignedBigInteger('harga_buku')->default(0)->after('publisher_buku');
      });
    }
  }

  public function down(): void
  {
    if (Schema::hasColumn('bukus', 'harga_buku')) {
      Schema::table('bukus', function (Blueprint $table) {
        $table->dropColumn('harga_buku');
      });
    }
  }
};
