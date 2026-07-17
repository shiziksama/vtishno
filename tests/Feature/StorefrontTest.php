<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Mail\AdminNewOrderMail;
use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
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
        $this->get('/')->assertOk()->assertSee('Small joyful things');
        $this->get('/uk')->assertOk()->assertSee('Маленькі радісні речі');
        $this->get('/shop')->assertOk()->assertSee('Grebinets');
        $this->get('/uk/collections/pysankova-kolektsiia')->assertOk()->assertSee('Писанкова колекція');
    }

    public function test_product_page_and_cart_work(): void
    {
        $product = Product::where('sku', 'VT-001')->firstOrFail();

        $this->get('/products/grebinets')->assertOk()->assertSee('Add to cart');
        $this->assertSame(4800, $product->price);
        $this->post(route('en.cart.add', $product), ['quantity' => 2])->assertRedirect();
        $this->get(route('en.cart.show'))->assertOk()->assertSee('Grebinets')->assertSee('96.00');
    }

    public function test_checkout_creates_snapshot_and_decrements_stock(): void
    {
        Mail::fake();
        $product = Product::where('sku', 'VT-001')->firstOrFail();
        $stock = $product->stock_quantity;
        $this->post(route('en.cart.add', $product), ['quantity' => 2]);

        $response = $this->post(route('en.checkout.store'), [
            'first_name' => 'Test', 'last_name' => 'Buyer', 'email' => 'buyer@example.com',
            'phone' => '+380000000000', 'country_code' => 'UA', 'city' => 'Kyiv',
            'nova_poshta_location' => 'Branch 1', 'customer_comment' => 'Careful, please',
        ]);

        $order = Order::firstOrFail();
        $response->assertRedirect(route('en.checkout.success', $order));
        $this->assertSame(2, $order->shipping_items_count);
        $this->assertSame(600, $order->shipping_usd_cents);
        $this->assertSame(10200, $order->total_usd_cents);
        $this->assertSame($stock - 2, $product->fresh()->stock_quantity);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'sku' => 'VT-001', 'quantity' => 2]);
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

        foreach (['products', 'collections', 'posts', 'pages', 'currencies', 'shipping-zones', 'orders', 'newsletter-subscribers'] as $resource) {
            $this->get('/admin/'.$resource)->assertOk();
        }

        foreach (['products', 'collections', 'posts', 'pages', 'currencies', 'shipping-zones'] as $resource) {
            $this->get('/admin/'.$resource.'/create')->assertOk();
        }

        $this->get('/admin/products/'.Product::firstOrFail()->getRouteKey().'/edit')->assertOk();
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
}
