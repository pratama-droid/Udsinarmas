<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['no_faktur','user_id','total','bayar','kembali'];

    public function items() { return $this->hasMany(SaleItem::class); }
    public function user() { return $this->belongsTo(User::class); }
}
