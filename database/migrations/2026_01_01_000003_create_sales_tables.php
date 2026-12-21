<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('sales', function (Blueprint $t) {
            $t->id();
            $t->string('no_faktur')->unique();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedBigInteger('total');
            $t->unsignedBigInteger('bayar');
            $t->bigInteger('kembali')->default(0);
            $t->timestamps();
        });
        Schema::create('sale_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained();
            $t->integer('qty');
            $t->unsignedBigInteger('harga_beli')->default(0);
            $t->unsignedBigInteger('harga_jual');
            $t->unsignedBigInteger('subtotal');
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
    }
};
