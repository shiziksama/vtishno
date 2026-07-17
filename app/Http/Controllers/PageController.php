<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(string $slug): View
    {
        $page = Page::published()->with('translations')
            ->whereHas('translations', fn ($query) => $query
                ->where('locale', app()->getLocale())->where('slug', $slug))
            ->firstOrFail();

        return view('store.pages.show', compact('page'));
    }
}
