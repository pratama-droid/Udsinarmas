<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('stock_ins', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->integer('qty');
            $t->unsignedBigInteger('harga_beli')->default(0);
            $t->string('supplier')->nullable();
            $t->date('tanggal');
            $t->string('catatan')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('stock_ins'); }
};
