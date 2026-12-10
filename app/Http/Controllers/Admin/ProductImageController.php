<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Support\RemoteImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProductImageController extends Controller
{
    public function store(Request $request, int $product)
    {
        $product = Product::findOrFail($product);
        $request->validate([
            'images' => 'nullable|array|max:20',
            'images.*' => 'image|max:5120',
            'url' => 'nullable|url:http,https|max:2048',
        ], [], ['images.*' => 'obrázek', 'url' => 'adresa obrázku']);

        $paths = [];
        foreach ($request->file('images', []) as $file) $paths[] = $file->store('products/gallery', 'public');
        if ($request->filled('url')) {
            $path = RemoteImage::download($request->input('url'), 'products/gallery');
            if (! $path) throw ValidationException::withMessages(['url' => 'Obrázek z této adresy se nepodařilo stáhnout (musí to být veřejný JPG, PNG, WebP nebo GIF do 5 MB).']);
            $paths[] = $path;
        }
        if (! $paths) throw ValidationException::withMessages(['images' => 'Nevložil jsi žádný obrázek.']);

        $sort = (int) $product->images()->max('sort');
        foreach ($paths as $p) $product->images()->create(['path' => $p, 'sort' => ++$sort]);

        $msg = count($paths) === 1 ? 'Fotka přidána do galerie.' : 'Přidáno fotek: '.count($paths).'.';
        return $request->expectsJson() ? response()->json(['message' => $msg]) : back()->with('ok', $msg);
    }

    public function update(Request $request, int $product, int $image)
    {
        $img = $this->find($product, $image);
        $img->update($request->validate(['caption' => 'nullable|string|max:160']));
        return back()->with('ok', 'Popisek uložen.')->withFragment('galerie');
    }

    public function move(Request $request, int $product, int $image)
    {
        $img = $this->find($product, $image);
        $list = $img->product->images()->get()->values();
        $i = $list->search(fn ($x) => $x->id === $img->id);
        $j = $i + ($request->integer('dir') < 0 ? -1 : 1);
        if ($j >= 0 && $j < $list->count()) {
            $arr = $list->all(); [$arr[$i], $arr[$j]] = [$arr[$j], $arr[$i]];
            foreach ($arr as $n => $x) $x->update(['sort' => $n + 1]);
        }
        return back()->withFragment('galerie');
    }

    public function destroy(int $product, int $image)
    {
        $img = $this->find($product, $image);
        if (! str_starts_with($img->path, 'media/')) Storage::disk('public')->delete($img->path); // sdílené ilustrace necháváme
        $img->delete();
        return back()->with('ok', 'Fotka smazána.')->withFragment('galerie');
    }

    private function find(int $product, int $image): ProductImage
    {
        return ProductImage::where('product_id', $product)->with('product')->findOrFail($image);
    }
}
