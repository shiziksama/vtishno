<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\Currency;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\ShippingZone;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
            ['name' => env('ADMIN_NAME', 'Vtishno'), 'password' => Hash::make(env('ADMIN_PASSWORD', 'change-me'))],
        );

        foreach ([
            ['code' => 'USD', 'symbol' => '$', 'rate_from_usd' => 1, 'position' => 1],
            ['code' => 'EUR', 'symbol' => '€', 'rate_from_usd' => 0.86, 'position' => 2],
            ['code' => 'UAH', 'symbol' => '₴', 'rate_from_usd' => 41.5, 'position' => 3],
        ] as $currency) {
            Currency::updateOrCreate(['code' => $currency['code']], [...$currency, 'is_enabled' => true]);
        }

        $this->seedShipping();
        $collection = $this->seedCollection();
        $this->seedProducts($collection);
        $this->seedContent();
    }

    private function seedShipping(): void
    {
        $zones = [
            ['name' => 'Ukraine', 'rate' => 300, 'ukraine' => true, 'fallback' => false, 'countries' => ['UA']],
            ['name' => 'Europe', 'rate' => 1000, 'ukraine' => false, 'fallback' => false, 'countries' => ['AD', 'AL', 'AT', 'AX', 'BA', 'BE', 'BG', 'BY', 'CH', 'CY', 'CZ', 'DE', 'DK', 'EE', 'ES', 'FI', 'FO', 'FR', 'GB', 'GE', 'GI', 'GR', 'HR', 'HU', 'IE', 'IM', 'IS', 'IT', 'LI', 'LT', 'LU', 'LV', 'MC', 'MD', 'ME', 'MK', 'MT', 'NL', 'NO', 'PL', 'PT', 'RO', 'RS', 'SE', 'SI', 'SJ', 'SK', 'SM', 'TR', 'VA']],
            ['name' => 'North America', 'rate' => 3000, 'ukraine' => false, 'fallback' => false, 'countries' => ['US', 'CA', 'MX']],
            ['name' => 'Other countries', 'rate' => 4000, 'ukraine' => false, 'fallback' => true, 'countries' => []],
        ];

        foreach ($zones as $data) {
            $zone = ShippingZone::updateOrCreate(['name' => $data['name']], [
                'rate_per_item_usd_cents' => $data['rate'], 'is_ukraine' => $data['ukraine'],
                'is_fallback' => $data['fallback'], 'is_enabled' => true,
            ]);
            foreach ($data['countries'] as $country) {
                $zone->countries()->updateOrCreate(['country_code' => $country]);
            }
        }
    }

    private function seedCollection(): Collection
    {
        $collection = Collection::updateOrCreate(['id' => 1], ['is_published' => true, 'is_featured' => true, 'position' => 1]);
        $collection->translations()->updateOrCreate(['locale' => 'en'], [
            'name' => 'Pysanka Collection', 'slug' => 'pysanka-collection',
            'description' => 'Small hand-painted guardians inspired by Ukrainian spring traditions.',
            'seo_title' => 'Pysanka ceramic collection', 'seo_description' => 'Hand-painted ceramic characters from Kyiv.',
        ]);
        $collection->translations()->updateOrCreate(['locale' => 'uk'], [
            'name' => 'Писанкова колекція', 'slug' => 'pysankova-kolektsiia',
            'description' => 'Маленькі розписані вручну обереги, натхнені українською весною.',
            'seo_title' => 'Писанкова колекція кераміки', 'seo_description' => 'Авторські керамічні персонажі ручної роботи з Києва.',
        ]);

        return $collection;
    }

    private function seedProducts(Collection $collection): void
    {
        $products = [
            ['Grebinets', 'Гребінці', 48, '#201b28', '#f24d61'],
            ['Tulip', 'Тюліп', 48, '#31775a', '#e55348'],
            ['Ruchka', 'Ручка', 42, '#f1c03d', '#292735'],
            ['Stezhky', 'Стежки', 48, '#b92622', '#f0b731'],
            ['Murka Cup', 'Киця Мурка', 52, '#1d1d25', '#ec495f'],
            ['Olia Cup', 'Котик Оля', 52, '#f2ca37', '#e85c40'],
            ['Forget-me-not', 'Незабудка', 47, '#558bcb', '#f2793d'],
            ['Mama Bowl', 'Мамча боул', 65, '#d95b61', '#f4d3c9'],
        ];

        foreach ($products as $index => [$en, $uk, $price, $body, $accent]) {
            $product = Product::updateOrCreate(['sku' => 'VT-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT)], [
                'collection_id' => $collection->id, 'price_usd_cents' => $price * 100,
                'stock_quantity' => $index === 1 ? 0 : 5 + $index, 'is_published' => true,
                'is_featured' => $index < 4, 'position' => $index + 1,
            ]);
            $product->translations()->updateOrCreate(['locale' => 'en'], [
                'name' => $en, 'slug' => str($en)->slug(),
                'short_description' => 'A one-of-a-kind ceramic character shaped and painted entirely by hand.',
                'description' => '<p>Every piece is formed, glazed and painted in the Kyiv studio. Small differences make each character truly yours.</p>',
                'seo_title' => $en.' handmade ceramic', 'seo_description' => 'Original hand-painted ceramic by Vtishno.',
            ]);
            $product->translations()->updateOrCreate(['locale' => 'uk'], [
                'name' => $uk, 'slug' => str($uk)->slug(),
                'short_description' => 'Унікальний керамічний персонаж, повністю сформований і розписаний вручну.',
                'description' => '<p>Кожна робота формується, глазурується та розписується вручну в київській майстерні. Маленькі відмінності роблять вашого персонажа особливим.</p>',
                'seo_title' => $uk.' — кераміка ручної роботи', 'seo_description' => 'Авторська розписана вручну кераміка від Втішно.',
            ]);

            $path = "demo/product-{$product->id}.svg";
            Storage::disk('public')->put($path, $this->productSvg($body, $accent, $index));
            $product->images()->updateOrCreate(['path' => $path], ['is_primary' => true, 'position' => 0, 'alt_en' => $en, 'alt_uk' => $uk]);
        }
    }

    private function seedContent(): void
    {
        $post = Post::updateOrCreate(['id' => 1], ['cover_path' => 'demo/product-3.svg', 'is_published' => true, 'is_featured' => true, 'published_at' => now()]);
        $post->translations()->updateOrCreate(['locale' => 'en'], [
            'title' => 'Little guardians in a modern home', 'slug' => 'little-guardians',
            'excerpt' => 'How an old decorative language finds a new, joyful shape.',
            'content' => '<p>These characters began as a conversation between familiar Ukrainian symbols and everyday objects.</p><p>They are not exact copies of one another. Each smile, flower and line is painted slowly by hand.</p>',
            'seo_title' => 'Little ceramic guardians', 'seo_description' => 'A story from the Vtishno ceramic studio.',
        ]);
        $post->translations()->updateOrCreate(['locale' => 'uk'], [
            'title' => 'Котики-писанки як маленькі обереги в сучасному домі', 'slug' => 'kotyky-pysanky',
            'excerpt' => 'Як знайома декоративна мова знаходить нову, радісну форму.',
            'content' => '<p>Ці персонажі почалися з розмови між знайомими українськими символами та повсякденними речами.</p><p>Вони не бувають однаковими. Кожна усмішка, квітка й лінія повільно малюється вручну.</p>',
            'seo_title' => 'Керамічні котики-обереги', 'seo_description' => 'Історія з керамічної майстерні Втішно.',
        ]);

        foreach ([['about', 'About us', 'Про нас'], ['delivery', 'Delivery', 'Доставка'], ['contacts', 'Contacts', 'Контакти']] as [$slug, $en, $uk]) {
            $page = Page::updateOrCreate(['id' => crc32($slug) % 100000 + 1], ['is_published' => true]);
            $page->translations()->updateOrCreate(['locale' => 'en'], ['title' => $en, 'slug' => $slug, 'content' => '<p>Vtishno is a small ceramic studio in Kyiv, Ukraine.</p>', 'seo_title' => $en, 'seo_description' => $en.' at Vtishno Shop.']);
            $page->translations()->updateOrCreate(['locale' => 'uk'], ['title' => $uk, 'slug' => match ($slug) {
                'about' => 'pro-nas', 'delivery' => 'dostavka', default => 'kontakty'
            }, 'content' => '<p>Втішно — маленька керамічна майстерня в Києві.</p>', 'seo_title' => $uk, 'seo_description' => $uk.' у крамниці Втішно.']);
        }
    }

    private function productSvg(string $body, string $accent, int $index): string
    {
        $x = 35 + (($index * 17) % 45);

        return <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 630">
          <defs><linearGradient id="bg" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#f4d8f3"/><stop offset="1" stop-color="#d8b9e8"/></linearGradient></defs>
          <rect width="600" height="630" fill="url(#bg)"/><circle cx="300" cy="510" r="170" fill="#c792c9" opacity=".25"/>
          <path d="M180 245L225 135l76 70 76-70 45 110v205c0 82-57 125-121 125s-121-43-121-125V245Z" fill="{$body}" stroke="#fff" stroke-width="10"/>
          <circle cx="255" cy="315" r="13" fill="#d8df48"/><circle cx="347" cy="315" r="13" fill="#d8df48"/>
          <path d="M284 355q17 17 34 0M301 350v18" fill="none" stroke="#ff9ba3" stroke-width="8" stroke-linecap="round"/>
          <path d="M210 430q90-{$x} 180 0M220 470q80 {$x} 160 0" fill="none" stroke="{$accent}" stroke-width="18" stroke-linecap="round"/>
          <circle cx="235" cy="405" r="19" fill="#fff"/><circle cx="367" cy="405" r="19" fill="#f5c22d"/>
        </svg>
        SVG;
    }
}
