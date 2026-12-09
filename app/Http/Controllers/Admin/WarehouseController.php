<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockReceipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Sklad a expedice. Čtečka čárových kódů (USB/Bluetooth) se chová jako klávesnice:
 * napíše kód a Enter, takže stačí obyčejné pole s fokusem.
 */
class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        $product = $request->filled('produkt') ? Product::find($request->integer('produkt')) : null;
        $toShip = Order::whereIn('status', ['new', 'packing'])->withCount('items')->oldest()->take(15)->get();
        $receipts = StockReceipt::with(['product', 'user'])->latest()->take(15)->get();
        $low = Product::active()->where('stock', '<=', 3)->orderBy('stock')->take(10)->get();
        $suppliers = StockReceipt::whereNotNull('supplier')->distinct()->orderBy('supplier')->pluck('supplier');
        return view('admin.warehouse', compact('product', 'toShip', 'receipts', 'low', 'suppliers'));
    }

    /** One scan: order number → order detail (expedice), SKU/EAN → příjem zboží. */
    public function scan(Request $request)
    {
        $code = trim((string) $request->validate(['code' => 'required|string|max:60'])['code']);
        if ($order = Order::where('number', $code)->first()) {
            if ($order->status === 'new') $order->update(['status' => 'packing']);
            return redirect()->route('admin.orders.show', $order)->with('ok', "Naskenováno: objednávka #{$order->number} – balíme.");
        }
        $product = Product::where('sku', $code)->orWhere('ean', $code)->first();
        if ($product) return redirect()->route('admin.warehouse', ['produkt' => $product->id])->with('ok', "Naskenováno: {$product->name}.");
        return back()->withErrors(['code' => "Kód „{$code}“ neznáme – není to číslo objednávky, SKU ani EAN produktu."]);
    }

    public function receive(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:-9999|max:9999|not_in:0',
            'supplier' => 'nullable|string|max:120',
            'document' => 'nullable|string|max:60',
        ], [], ['quantity' => 'počet kusů', 'supplier' => 'dodavatel', 'document' => 'dodací list']);
        DB::transaction(function () use ($data, $request) {
            $p = Product::lockForUpdate()->find($data['product_id']);
            $p->update(['stock' => max(0, $p->stock + $data['quantity'])]);
            StockReceipt::create($data + ['user_id' => $request->user()->id]);
        });
        $p = Product::find($data['product_id']);
        return redirect()->route('admin.warehouse')->with('ok', ($data['quantity'] > 0 ? 'Naskladněno' : 'Odepsáno').' '.abs($data['quantity'])." ks: {$p->name} (skladem {$p->stock} ks).");
    }

    /** Štítek 100 × 150 mm pro termotiskárnu (tiskne se z prohlížeče). */
    public function label(Order $order)
    {
        return view('admin.label', ['order' => $order->load('items')]);
    }

    /** Štítky do regálu s čárovým kódem SKU. */
    public function shelfLabels(Request $request)
    {
        $products = Product::active()->orderBy('name')->get();
        return view('admin.shelf-labels', compact('products'));
    }
}
