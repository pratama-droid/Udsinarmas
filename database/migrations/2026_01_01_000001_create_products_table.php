<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('kode')->unique();          // kode / barcode sparepart
            $t->string('nama');
            $t->string('kategori')->nullable();
            $t->string('merek_motor')->nullable();
            $t->unsignedBigInteger('harga_beli')->default(0);
            $t->unsignedBigInteger('harga_jual')->default(0);
            $t->integer('stok')->default(0);
            $t->integer('stok_minimum')->default(5);
            $t->string('lokasi_rak')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('products'); }
};
