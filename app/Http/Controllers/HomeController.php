<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $collections = Collection::published()->with('translations')->orderBy('position')->get();
        $featuredProducts = Product::published()->with(['translations', 'images'])
            ->where('is_featured', true)->orderBy('position')->limit(4)->get();

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::published()->with(['translations', 'images'])->latest()->limit(4)->get();
        }

        $availableProducts = Product::published()->with(['translations', 'images'])
            ->where('stock_quantity', '>', 0)->latest()->limit(5)->get();
        $featuredPost = Post::published()->with('translations')
            ->orderByDesc('is_featured')->latest('published_at')->first();
        $heroPath = Setting::query()->where('key', Setting::HOME_HERO_IMAGE)->value('value');

        return view('store.home', compact('collections', 'featuredProducts', 'availableProducts', 'featuredPost', 'heroPath'));
    }
}
