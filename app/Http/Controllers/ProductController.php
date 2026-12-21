<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->when($request->q, fn($q, $s) => $q->where(fn($w) =>
                $w->where('nama', 'like', "%$s%")->orWhere('kode', 'like', "%$s%")
                  ->orWhere('merek_motor', 'like', "%$s%")))
            ->when($request->status === 'menipis', fn($q) => $q->menipis())
            ->when($request->status === 'habis', fn($q) => $q->habis())
            ->orderBy('nama')->paginate(15)->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create() { return view('products.create', ['kode' => request('kode')]); }

    public function store(Request $request)
    {
        Product::create($this->validated($request));
        return redirect()->route('products.index')->with('ok', 'Sparepart berhasil ditambahkan.');
    }

    public function edit(Product $product) { return view('products.edit', compact('product')); }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request, $product->id));
        return redirect()->route('products.index')->with('ok', 'Sparepart berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->saleItems()->exists()) {
            return back()->with('err', 'Sparepart sudah punya riwayat penjualan, tidak bisa dihapus.');
        }
        $product->delete();
        return back()->with('ok', 'Sparepart dihapus.');
    }

    /** Cari berdasarkan kode/barcode persis (dipakai hasil scan) */
    public function find(Request $request)
    {
        $p = Product::where('kode', $request->code)->first();
        return $p ? response()->json($p) : response()->json(['message' => 'Tidak ditemukan'], 404);
    }

    /** Cari berdasarkan nama (input manual di kasir) */
    public function search(Request $request)
    {
        $s = (string) $request->q;
        return Product::where('nama', 'like', "%$s%")->orWhere('kode', 'like', "%$s%")
            ->orderBy('nama')->limit(8)->get();
    }

    private function validated(Request $request, ?int $id = null): array
    {
        $data = $request->validate([
            'kode'         => ['required','string','max:100', Rule::unique('products','kode')->ignore($id)],
            'nama'         => 'required|string|max:255',
            'kategori'     => 'nullable|string|max:100',
            'merek_motor'  => 'nullable|string|max:100',
            'harga_beli'   => 'required|integer|min:0',
            'harga_jual'   => 'required|integer|min:0',
            'stok'         => 'nullable|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'lokasi_rak'   => 'nullable|string|max:50',
        ]);
        $data['stok'] = (int) ($data['stok'] ?? 0);
        return $data;
    }
}
