<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index() { return view('pos.index'); }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'items'       => 'required|array|min:1',
            'items.*.id'  => 'required|integer|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'bayar'       => 'required|integer|min:0',
        ]);

        try {
            $sale = DB::transaction(function () use ($data) {
                $total = 0;
                $rows  = [];

                foreach ($data['items'] as $it) {
                    $p = Product::lockForUpdate()->find($it['id']);
                    if ($p->stok < $it['qty']) {
                        throw new \RuntimeException("Stok {$p->nama} tidak cukup (sisa {$p->stok}).");
                    }
                    $p->decrement('stok', $it['qty']);   // stok otomatis berkurang
                    $sub = $p->harga_jual * $it['qty'];
                    $total += $sub;
                    $rows[] = [
                        'product_id' => $p->id, 'qty' => $it['qty'],
                        'harga_beli' => $p->harga_beli, 'harga_jual' => $p->harga_jual, 'subtotal' => $sub,
                    ];
                }

                if ($data['bayar'] < $total) {
                    throw new \RuntimeException('Uang bayar kurang dari total belanja.');
                }

                $urut = Sale::whereDate('created_at', today())->count() + 1;
                $sale = Sale::create([
                    'no_faktur' => 'INV-' . now()->format('ymd') . '-' . str_pad($urut, 4, '0', STR_PAD_LEFT),
                    'user_id'   => auth()->id(),
                    'total'     => $total,
                    'bayar'     => $data['bayar'],
                    'kembali'   => $data['bayar'] - $total,
                ]);
                $sale->items()->createMany($rows);
                return $sale;
            });
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['redirect' => route('pos.receipt', $sale)]);
    }

    public function receipt(Sale $sale)
    {
        $sale->load('items.product', 'user');
        return view('pos.receipt', compact('sale'));
    }
}
