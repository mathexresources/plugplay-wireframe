<?php

namespace App\Http\Controllers;

use App\Models\CarModel;
use App\Models\Product;
use App\Models\Showcase;

class HomeController extends Controller
{
    public function index()
    {
        $models = CarModel::orderBy('sort')->get();
        $popular = $models->where('is_popular', true)->take(5)->map(function ($m) {
            $m->upgrade_count = $m->fittingProductsQuery()->where('is_universal', false)->count()
                + Product::active()->where('is_universal', true)->count();
            return $m;
        });
        $showcases = Showcase::with('product')->where('is_approved', true)->latest()->take(3)->get();
        // Fallback showcase cards built from top products when nobody has uploaded photos yet
        $featured = Product::active()->where('is_universal', false)->with(['carModels', 'images', 'category'])
            ->orderByRaw('image is null')->orderByDesc('sold_count')->take(3)->get();
        // products with a real photo for the hero and the collage
        $photos = Product::active()->whereNotNull('image')->with('category')->orderByDesc('sold_count')->take(7)->get();
        $stats = [
            'products' => Product::active()->count(),
            'models' => $models->count(),
            'guides' => \App\Models\Guide::where('is_published', true)->count(),
        ];

        $carsJson = $models->groupBy('brand')->map(fn ($g) => $g->map(fn ($m) => [
            'id' => $m->id, 'label' => $m->name.($m->code ? " ({$m->code})" : ''), 'years' => $m->years, 'bodies' => $m->bodyTypeList(),
        ])->values());

        return view('shop.home', compact('popular', 'showcases', 'featured', 'carsJson', 'photos', 'stats'));
    }
}
