<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockIn;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function range(Request $r): array
    {
        return [
            $r->input('dari', now()->startOfMonth()->toDateString()),
            $r->input('sampai', now()->toDateString()),
        ];
    }

    public function stok()
    {
        $products = Product::orderBy('nama')->get();
        return view('reports.stok', [
            'products'   => $products,
            'totalNilai' => $products->sum(fn($p) => $p->stok * $p->harga_beli),
        ]);
    }

    public function penjualan(Request $request)
    {
        [$dari, $sampai] = $this->range($request);
        $sales = Sale::with(['user','items.product'])
            ->whereDate('created_at', '>=', $dari)->whereDate('created_at', '<=', $sampai)
            ->latest()->get();

        $laba = SaleItem::whereIn('sale_id', $sales->pluck('id'))
            ->selectRaw('COALESCE(SUM((harga_jual - harga_beli) * qty),0) as l')->value('l');

        return view('reports.penjualan', compact('sales', 'dari', 'sampai', 'laba'));
    }

    public function barangMasuk(Request $request)
    {
        [$dari, $sampai] = $this->range($request);
        $items = StockIn::with(['product','user'])
            ->whereDate('tanggal', '>=', $dari)->whereDate('tanggal', '<=', $sampai)
            ->latest('tanggal')->get();

        return view('reports.barang_masuk', compact('items', 'dari', 'sampai'));
    }
}
