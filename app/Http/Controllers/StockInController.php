<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    public function index()
    {
        $items = StockIn::with(['product','user'])->latest()->paginate(15);
        return view('stock_in.index', compact('items'));
    }

    public function create() { return view('stock_in.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode'       => 'required|string|exists:products,kode',
            'qty'        => 'required|integer|min:1',
            'harga_beli' => 'required|integer|min:0',
            'supplier'   => 'nullable|string|max:150',
            'tanggal'    => 'required|date',
            'catatan'    => 'nullable|string|max:255',
        ], ['kode.exists' => 'Kode sparepart belum terdaftar. Tambahkan dulu di Data Sparepart.']);

        DB::transaction(function () use ($data) {
            $p = Product::where('kode', $data['kode'])->lockForUpdate()->firstOrFail();
            $p->increment('stok', $data['qty']);
            $p->update(['harga_beli' => $data['harga_beli']]);

            StockIn::create([
                'product_id' => $p->id,
                'user_id'    => auth()->id(),
                'qty'        => $data['qty'],
                'harga_beli' => $data['harga_beli'],
                'supplier'   => $data['supplier'] ?? null,
                'tanggal'    => $data['tanggal'],
                'catatan'    => $data['catatan'] ?? null,
            ]);
        });

        return redirect()->route('stock-in.create')->with('ok', 'Barang masuk tercatat, stok bertambah.');
    }
}
