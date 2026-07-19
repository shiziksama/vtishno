<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [route('en.home'), route('uk.home'), route('en.catalog.index'), route('uk.catalog.index')];

        foreach ([Collection::published(), Tag::published(), Product::published(), Post::published(), Page::published()] as $query) {
            foreach ($query->with('translations')->get() as $model) {
                foreach ($model->translations as $translation) {
                    $type = match (true) {
                        $model instanceof Collection => 'collections.show',
                        $model instanceof Tag => 'tags.show',
                        $model instanceof Product => 'products.show',
                        $model instanceof Post => 'blog.show',
                        default => 'pages.show',
                    };
                    $urls[] = route($translation->locale.'.'.$type, $translation->slug);
                }
            }
        }

        return response()->view('store.sitemap', ['urls' => array_unique($urls)])
            ->header('Content-Type', 'application/xml');
    }
}
