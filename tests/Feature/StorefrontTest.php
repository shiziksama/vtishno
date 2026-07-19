<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Filament\Forms\ContentEditor;
use App\Filament\Resources\ProductResource\Pages\CreateProduct;
use App\Filament\Resources\ProductResource\Pages\EditProduct;
use App\Filament\Resources\TagResource\Pages\CreateTag;
use App\Mail\AdminNewOrderMail;
use App\Mail\OrderConfirmationMail;
use App\Models\Collection as ProductCollection;
use App\Models\Order;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Tag;
use App\Models\User;
use App\Support\Money;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_english_and_ukrainian_storefronts_render(): void
    {
        $this->get('/')->assertOk()->assertSee('Pysanka Collection');
        $this->get('/uk')->assertOk()->assertSee('Писанкова колекція');
        $this->get('/shop')->assertOk()->assertSee('Grebinets');
        $this->get('/uk/collections/pysankova-kolektsiia')->assertOk()->assertSee('Писанкова колекція');
    }

    public function test_article_content_renders_uploaded_images_in_a_responsive_gallery(): void
    {
        Storage::disk('public')->put('content/posts/first.jpg', 'first image');
        Storage::disk('public')->put('content/posts/second.jpg', 'second image');

        $post = Post::firstOrFail();
        $post->translations()->where('locale', 'en')->update([
            'content' => <<<'HTML'
                <p>Before gallery</p>
                <div class="grid-layout" data-cols="2" data-from-breakpoint="md">
                    <div class="grid-layout-col" data-col-span="1"><img src="" data-id="content/posts/first.jpg" alt="First"></div>
                    <div class="grid-layout-col" data-col-span="1"><img src="" data-id="content/posts/second.jpg" alt="Second"></div>
                </div>
                HTML,
        ]);

        $this->get('/blog/little-guardians')
            ->assertOk()
            ->assertSee('class="grid-layout"', false)
            ->assertSee('data-from-breakpoint="md"', false)
            ->assertSee('--cols: repeat(2, minmax(0, 1fr))', false)
            ->assertSee(Storage::disk('public')->url('content/posts/first.jpg'), false)
            ->assertSee(Storage::disk('public')->url('content/posts/second.jpg'), false);
    }

    public function test_article_page_contains_localized_breadcrumbs(): void
    {
        $this->get('/blog/little-guardians')
            ->assertOk()
            ->assertSee('aria-label="Breadcrumbs"', false)
            ->assertSee('href="'.route('en.home').'"', false)
            ->assertSee('href="'.route('en.blog.index').'"', false)
            ->assertSeeInOrder(['Home', 'Journal', 'Little guardians in a modern home'])
            ->assertSee('"@type":"BreadcrumbList"', false);

        $this->get('/uk/blog/kotyky-pysanky')
            ->assertOk()
            ->assertSee('aria-label="Навігаційний ланцюжок"', false)
            ->assertSee('href="'.route('uk.home').'"', false)
            ->assertSee('href="'.route('uk.blog.index').'"', false)
            ->assertSeeInOrder(['Головна', 'Блог', 'Котики-писанки як маленькі обереги в сучасному домі']);
    }

    public function test_content_editor_enables_image_uploads_and_grids(): void
    {
        $editor = ContentEditor::make('content', 'content/posts');
        $toolbarButtons = (new \ReflectionProperty($editor, 'toolbarButtons'))->getValue($editor);

        $this->assertTrue($editor->hasFileAttachments());
        $this->assertSame(['attachFiles', 'grid'], $toolbarButtons[0]);
        $this->assertSame('public', $editor->getFileAttachmentsDiskName());
        $this->assertSame('content/posts', $editor->getFileAttachmentsDirectory());
    }

    public function test_content_editor_media_buttons_are_clearly_visible_in_admin(): void
    {
        $this->actingAs(User::firstOrFail());

        $this->get('/admin/posts/create')
            ->assertOk()
            ->assertSee('Додати фото')
            ->assertSee('Галерея / колонки');
    }

    public function test_home_banner_is_image_only_and_links_to_catalog(): void
    {
        Setting::query()->create([
            'key' => Setting::HOME_HERO_IMAGE,
            'value' => 'demo/product-2.svg',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('class="hero" href="'.route('en.catalog.index').'"', false)
            ->assertSee(Storage::url('demo/product-2.svg'), false)
            ->assertDontSee('hero__copy', false)
            ->assertDontSee('hero__title', false);
    }

    public function test_home_banner_does_not_fall_back_to_a_product_image(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('class="hero"', false)
            ->assertDontSee('class="hero__image"', false);
    }

    public function test_header_uses_a_burger_menu_with_sorted_dynamic_links(): void
    {
        foreach ([
            ['position' => 20, 'name' => 'Later collection', 'slug' => 'later-collection'],
            ['position' => 0, 'name' => 'Early collection', 'slug' => 'early-collection'],
        ] as $data) {
            $collection = ProductCollection::create(['position' => $data['position'], 'is_published' => true]);
            $collection->translations()->create(['locale' => 'en', 'name' => $data['name'], 'slug' => $data['slug']]);
        }

        foreach ([
            ['position' => 20, 'name' => 'Later tag', 'slug' => 'later-tag'],
            ['position' => 0, 'name' => 'Early tag', 'slug' => 'early-tag'],
        ] as $data) {
            $tag = Tag::create(['position' => $data['position'], 'is_published' => true]);
            $tag->translations()->create(['locale' => 'en', 'name' => $data['name'], 'slug' => $data['slug']]);
        }

        $this->get('/')
            ->assertOk()
            ->assertSee('class="site-header__menu-button"', false)
            ->assertDontSee('class="site-nav"', false)
            ->assertSeeInOrder([
                'Collections', 'Early collection', 'Pysanka Collection', 'Later collection',
                'Tags', 'Early tag', 'Later tag', 'About us', 'Blog', 'Contacts', 'Delivery',
            ]);
    }

    public function test_footer_lists_shop_taxonomies_and_instagram_instead_of_email(): void
    {
        $tag = Tag::create(['position' => 1, 'is_published' => true]);
        $tag->translations()->create(['locale' => 'en', 'name' => 'Footer tag', 'slug' => 'footer-tag']);

        $this->get('/')
            ->assertOk()
            ->assertSee('site-footer__subheading', false)
            ->assertSee('Pysanka Collection')
            ->assertSee('Footer tag')
            ->assertSee('href="https://www.instagram.com/vtishno"', false)
            ->assertDontSee('mailto:', false);
    }

    public function test_product_page_and_cart_work(): void
    {
        $product = Product::where('sku', 'VT-001')->firstOrFail();

        $response = $this->get('/products/grebinets');

        $response->assertOk()
            ->assertSee('Add to cart')
            ->assertSeeInOrder(['Shop', 'Pysanka Collection', 'Grebinets'])
            ->assertSee('href="'.route('en.collections.show', 'pysanka-collection').'"', false)
            ->assertDontSee('product-detail__eyebrow', false)
            ->assertDontSee('VT-001');
        $this->assertSame(4800, $product->price);
        $this->postJson(route('en.cart.add', $product), ['quantity' => 2])->assertOk();
        $this->get(route('en.cart.show'))->assertOk()->assertSee('Grebinets')->assertSee('96.00');
        $this->get(route('en.checkout.show'))->assertOk()->assertSee('Grebinets')->assertSee('$96.00');
    }

    public function test_cart_actions_return_ajax_payloads(): void
    {
        $product = Product::where('sku', 'VT-001')->firstOrFail();

        $this->postJson(route('en.cart.add', $product), ['quantity' => 2])
            ->assertOk()
            ->assertJsonPath('message', __('store.added_to_cart'))
            ->assertJsonPath('cartCount', 2)
            ->assertJsonFragment(['cartCount' => 2])
            ->assertJsonStructure(['cartHtml']);

        $this->patchJson(route('en.cart.update', $product), ['quantity' => 1])
            ->assertOk()
            ->assertJsonPath('cartCount', 1);

        $this->deleteJson(route('en.cart.remove', $product))
            ->assertOk()
            ->assertJsonPath('cartCount', 0);
    }

    public function test_newsletter_subscription_returns_an_ajax_message(): void
    {
        $this->postJson(route('en.newsletter'), ['email' => 'Person@Example.com'])
            ->assertOk()
            ->assertJsonPath('message', __('store.subscribed'));

        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'person@example.com']);
    }

    public function test_money_is_formatted_for_the_storefront_locale(): void
    {
        $usd = Money::currency('USD');
        $uah = Money::currency('UAH');

        $this->assertSame('$1,234.50', Money::format(123450, $usd, 'en'));
        $this->assertSame("1\u{00A0}234,50\u{00A0}USD", Money::format(123450, $usd, 'uk'));
        $this->assertSame("1\u{00A0}992,00\u{00A0}₴", Money::format(4800, $uah, 'uk'));
    }

    public function test_out_of_stock_product_is_marked_as_sold_out_in_each_locale(): void
    {
        Product::where('sku', 'VT-001')->update(['stock_quantity' => 0]);

        $this->get('/products/grebinets')->assertOk()->assertSee('Sold out');
        $this->get('/uk/products/grebinci')->assertOk()->assertSee('Продано');
    }

    public function test_checkout_creates_snapshot_and_decrements_stock(): void
    {
        Mail::fake();
        $product = Product::where('sku', 'VT-001')->firstOrFail();
        $stock = $product->stock_quantity;
        $this->post(route('en.cart.add', $product), ['quantity' => 2]);

        $response = $this->postJson(route('en.checkout.store'), [
            'first_name' => 'Test', 'last_name' => 'Buyer', 'email' => 'buyer@example.com',
            'phone' => '+380000000000', 'country_code' => 'UA', 'city' => 'Kyiv',
            'nova_poshta_location' => 'Branch 1', 'customer_comment' => 'Careful, please',
        ]);

        $order = Order::firstOrFail();
        $response->assertOk()->assertJsonPath('redirectUrl', route('en.checkout.success', $order));
        $this->assertSame(2, $order->shipping_items_count);
        $this->assertSame(600, $order->shipping_usd_cents);
        $this->assertSame(10200, $order->total_usd_cents);
        $this->assertSame($stock - 2, $product->fresh()->stock_quantity);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'sku' => 'VT-001', 'quantity' => 2]);
        $this->get(route('en.checkout.success', $order))->assertOk()->assertSee('$102.00');
        $this->assertStringContainsString('$102.00', (new OrderConfirmationMail($order->load('items')))->render());
        $this->assertStringContainsString('$102.00', (new AdminNewOrderMail($order))->render());
        Mail::assertSent(OrderConfirmationMail::class);
        Mail::assertSent(AdminNewOrderMail::class);
    }

    public function test_cancelling_an_order_restores_stock_once(): void
    {
        Mail::fake();
        $product = Product::where('sku', 'VT-001')->firstOrFail();
        $originalStock = $product->stock_quantity;
        $this->post(route('en.cart.add', $product), ['quantity' => 1]);
        $this->post(route('en.checkout.store'), [
            'first_name' => 'Test', 'last_name' => 'Buyer', 'email' => 'buyer@example.com',
            'phone' => '+380000000000', 'country_code' => 'UA', 'city' => 'Kyiv', 'nova_poshta_location' => '1',
        ]);

        $order = Order::firstOrFail();
        $order->update(['status' => OrderStatus::Cancelled]);
        $this->assertSame($originalStock, $product->fresh()->stock_quantity);
        $this->assertNotNull($order->fresh()->stock_returned_at);

        $order->touch();
        $this->assertSame($originalStock, $product->fresh()->stock_quantity);
    }

    public function test_filament_resources_are_available_to_admin(): void
    {
        $this->actingAs(User::firstOrFail());

        foreach (['products', 'collections', 'tags', 'posts', 'pages', 'currencies', 'shipping-zones', 'orders', 'newsletter-subscribers', 'settings'] as $resource) {
            $this->get('/admin/'.$resource)->assertOk();
        }

        foreach (['products', 'collections', 'tags', 'posts', 'pages', 'currencies', 'shipping-zones', 'settings'] as $resource) {
            $this->get('/admin/'.$resource.'/create')->assertOk();
        }

        $this->get('/admin/products/'.Product::firstOrFail()->getRouteKey().'/edit')->assertOk();
    }

    public function test_admin_can_create_a_product_with_tabbed_translations(): void
    {
        $this->actingAs(User::firstOrFail());

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'sku' => 'TABS-001',
                'price' => 2500,
                'stock_quantity' => 4,
                'images' => [],
                'translations' => [
                    'en' => ['name' => 'Tabbed product', 'slug' => 'tabbed-product'],
                    'uk' => ['name' => 'Товар у вкладках', 'slug' => 'tovar-u-vkladkakh'],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $product = Product::where('sku', 'TABS-001')->firstOrFail();

        $this->assertDatabaseHas('product_translations', [
            'product_id' => $product->id,
            'locale' => 'en',
            'name' => 'Tabbed product',
        ]);
        $this->assertDatabaseHas('product_translations', [
            'product_id' => $product->id,
            'locale' => 'uk',
            'name' => 'Товар у вкладках',
        ]);
    }

    public function test_admin_can_update_an_existing_tabbed_translation(): void
    {
        $this->actingAs(User::firstOrFail());
        $product = Product::where('sku', 'VT-001')->firstOrFail();

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->fillForm(['translations.en.name' => 'Updated in tab'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('product_translations', [
            'product_id' => $product->id,
            'locale' => 'en',
            'name' => 'Updated in tab',
        ]);
    }

    public function test_admin_can_create_a_tag_and_assign_multiple_tags_to_a_product(): void
    {
        $this->actingAs(User::firstOrFail());

        Livewire::test(CreateTag::class)
            ->fillForm([
                'is_published' => true,
                'translations' => [
                    'en' => ['name' => 'Cups', 'slug' => 'cups'],
                    'uk' => ['name' => 'Чашки', 'slug' => 'chashky'],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $firstTag = Tag::firstOrFail();
        $secondTag = Tag::create(['is_published' => true]);
        $secondTag->translations()->createMany([
            ['locale' => 'en', 'name' => 'Gifts', 'slug' => 'gifts'],
            ['locale' => 'uk', 'name' => 'Подарунки', 'slug' => 'podarunky'],
        ]);
        $product = Product::where('sku', 'VT-001')->firstOrFail();

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->fillForm(['tags' => [$firstTag->id, $secondTag->id]])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEqualsCanonicalizing(
            [$firstTag->id, $secondTag->id],
            $product->fresh()->tags()->pluck('tags.id')->all(),
        );
    }

    public function test_tag_page_lists_products_without_showing_tags_on_product_page(): void
    {
        $tag = Tag::create(['is_published' => true]);
        $tag->translations()->createMany([
            ['locale' => 'en', 'name' => 'Secret tag', 'slug' => 'secret-tag'],
            ['locale' => 'uk', 'name' => 'Секретний тег', 'slug' => 'sekretnyi-teh'],
        ]);
        $product = Product::where('sku', 'VT-001')->firstOrFail();
        $product->tags()->attach($tag);

        $this->get('/tags/secret-tag')
            ->assertOk()
            ->assertSee('Secret tag')
            ->assertSee('Grebinets')
            ->assertSee('href="'.route('uk.tags.show', 'sekretnyi-teh').'"', false);

        $this->get('/products/grebinets')
            ->assertOk()
            ->assertSee('href="'.route('en.tags.show', 'secret-tag').'"', false)
            ->assertDontSee('product-detail__tags', false);
    }

    public function test_sitemap_contains_localized_product_urls(): void
    {
        $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('/products/grebinets', false)
            ->assertSee('/uk/products/grebinci', false);
    }

    public function test_product_hreflang_points_to_translated_slug(): void
    {
        $this->get('/products/grebinets')->assertOk()
            ->assertSee('href="'.route('uk.products.show', 'grebinci').'"', false);
    }

    public function test_product_gallery_has_zoom_and_scrollable_thumbnails(): void
    {
        $product = Product::where('sku', 'VT-001')->firstOrFail();
        $product->images()->create([
            'path' => 'demo/product-2.svg',
            'position' => 1,
            'alt_en' => 'Second product view',
            'alt_uk' => 'Другий ракурс товару',
        ]);

        $response = $this->get('/products/grebinets');

        $response->assertOk()
            ->assertSee('data-product-gallery', false)
            ->assertSee('product-gallery__zoom', false)
            ->assertSee('product-gallery__thumbs', false)
            ->assertSee('Show image 2');
    }

    public function test_product_page_contains_localized_breadcrumb_structured_data(): void
    {
        $this->get('/products/grebinets')->assertOk()
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('"position":1,"name":"Shop","item":"'.route('en.catalog.index').'"', false)
            ->assertSee('"position":2,"name":"Pysanka Collection","item":"'.route('en.collections.show', 'pysanka-collection').'"', false)
            ->assertSee('"position":3,"name":"Grebinets","item":"'.route('en.products.show', 'grebinets').'"', false);

        $this->get('/uk/products/grebinci')->assertOk()
            ->assertSee('"position":1,"name":"Крамниця"', false)
            ->assertSee('"position":2,"name":"Писанкова колекція"', false)
            ->assertSee('"position":3,"name":"Гребінці"', false);
    }
}
