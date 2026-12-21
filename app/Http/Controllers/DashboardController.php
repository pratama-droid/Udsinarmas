<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockIn;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalProduk'   => Product::count(),
            'totalStok'     => (int) Product::sum('stok'),
            'nilaiStok'     => (int) Product::selectRaw('COALESCE(SUM(stok * harga_beli),0) as n')->value('n'),
            'jumlahMenipis' => Product::menipis()->count(),
            'jumlahHabis'   => Product::habis()->count(),
            'penjualanHariIni' => (int) Sale::whereDate('created_at', today())->sum('total'),
            'trxHariIni'    => Sale::whereDate('created_at', today())->count(),
            'restok'        => Product::perluRestok()->orderBy('stok')->limit(10)->get(),
            'penjualanTerakhir' => Sale::with('user')->latest()->limit(5)->get(),
            'masukTerakhir' => StockIn::with('product')->latest()->limit(5)->get(),
            'terlaris'      => SaleItem::selectRaw('product_id, SUM(qty) as total_qty')
                                ->groupBy('product_id')->orderByDesc('total_qty')
                                ->with('product')->limit(5)->get(),
        ];
        return view('dashboard', $data);
    }
}
