<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockIn extends Model
{
    protected $fillable = ['product_id','user_id','qty','harga_beli','supplier','tanggal','catatan'];
    protected $casts = ['tanggal' => 'date'];

    public function product() { return $this->belongsTo(Product::class); }
    public function user() { return $this->belongsTo(User::class); }
}
