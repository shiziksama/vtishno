<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = Post::published()->with('translations')->latest('published_at')->paginate(9);

        return view('store.blog.index', compact('posts'));
    }

    public function show(string $slug): View
    {
        $post = Post::published()->with('translations')
            ->whereHas('translations', fn ($query) => $query
                ->where('locale', app()->getLocale())->where('slug', $slug))
            ->firstOrFail();

        return view('store.blog.show', compact('post'));
    }
}
