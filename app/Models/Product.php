<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['kode','nama','kategori','merek_motor','harga_beli','harga_jual','stok','stok_minimum','lokasi_rak'];

    public function stockIns() { return $this->hasMany(StockIn::class); }
    public function saleItems() { return $this->hasMany(SaleItem::class); }

    public function scopeHabis($q)  { return $q->where('stok', '<=', 0); }
    public function scopeMenipis($q){ return $q->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum'); }
    public function scopePerluRestok($q) { return $q->whereColumn('stok', '<=', 'stok_minimum'); }

    public function getStatusAttribute(): string
    {
        if ($this->stok <= 0) return 'habis';
        if ($this->stok <= $this->stok_minimum) return 'menipis';
        return 'aman';
    }
}
