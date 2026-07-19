<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        $products = Product::published()->with(['translations', 'images'])
            ->orderBy('position')->latest()->paginate(config('shop.pagination'));

        return view('store.catalog.index', compact('products'));
    }

    public function collection(string $slug): View
    {
        $collection = Collection::published()->with('translations')
            ->whereHas('translations', fn ($query) => $query
                ->where('locale', app()->getLocale())->where('slug', $slug))
            ->firstOrFail();

        $products = $collection->products()->published()->with(['translations', 'images'])
            ->orderBy('position')->paginate(config('shop.pagination'));

        return view('store.catalog.collection', compact('collection', 'products'));
    }

    public function tag(string $slug): View
    {
        $tag = Tag::published()->with('translations')
            ->whereHas('translations', fn ($query) => $query
                ->where('locale', app()->getLocale())->where('slug', $slug))
            ->firstOrFail();

        $products = $tag->products()->published()->with(['translations', 'images'])
            ->orderBy('position')->paginate(config('shop.pagination'));

        return view('store.catalog.tag', compact('tag', 'products'));
    }

    public function show(string $slug): View
    {
        $product = Product::published()->with(['translations', 'images', 'collection.translations'])
            ->whereHas('translations', fn ($query) => $query
                ->where('locale', app()->getLocale())->where('slug', $slug))
            ->firstOrFail();

        $relatedProducts = Product::published()->with(['translations', 'images'])
            ->whereKeyNot($product->id)
            ->when($product->collection_id, fn ($query) => $query->where('collection_id', $product->collection_id))
            ->limit(4)->get();

        return view('store.catalog.show', compact('product', 'relatedProducts'));
    }
}
