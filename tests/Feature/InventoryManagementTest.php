<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\DeviceModel;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class InventoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_deducts_and_restores_variant_and_device_buckets(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $product = $this->makeProduct([
            'stock' => 50,
            'requires_device_model' => true,
            'mockup_type' => 'phone-case',
        ]);
        $variant = $product->variants()->create([
            'color_name' => 'Hitam',
            'color_hex' => '#191C1D',
            'size' => 'One Size',
            'stock' => 5,
            'low_stock_threshold' => 2,
        ]);
        $device = DeviceModel::create([
            'brand' => 'Samsung',
            'model_name' => 'Galaxy S24',
            'slug' => 'samsung-galaxy-s24',
            'stock' => 4,
            'low_stock_threshold' => 2,
            'is_active' => true,
        ]);
        $product->deviceModels()->attach($device->id);

        $cart = Cart::create(['user_id' => $user->id]);
        $this->addCartItem($cart, $product, 2, $variant, $device);

        $this->actingAs($user)->post(route('checkout.place'));
        $order = Order::latest('id')->firstOrFail();

        $this->assertSame(3, $variant->fresh()->stock);
        $this->assertSame(2, $device->fresh()->stock);
        $this->assertSame($variant->id, $order->items()->sole()->product_variant_id);
        $this->assertSame($device->id, $order->items()->sole()->device_model_id);

        $this->assertSame(2, StockMovement::where('order_id', $order->id)->where('type', 'out')->count());
        $this->assertSame(1, StockMovement::where('order_id', $order->id)->where('product_variant_id', $variant->id)->count());
        $this->assertSame(1, StockMovement::where('order_id', $order->id)->where('device_model_id', $device->id)->count());

        $this->actingAs($user)
            ->post(route('account.orders.cancel', ['order' => $order->order_number]))
            ->assertRedirect(route('account.orders'));

        $this->assertSame(5, $variant->fresh()->stock);
        $this->assertSame(4, $device->fresh()->stock);
        $this->assertSame(2, StockMovement::where('order_id', $order->id)->where('type', 'return')->count());
    }

    public function test_admin_inventory_pages_render_with_stock_widgets(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $outOfStock = $this->makeProduct(['name' => 'Produk Stok Nol', 'stock' => 0]);
        $this->makeProduct(['name' => 'Produk Aman', 'stock' => 40]);

        $device = DeviceModel::create([
            'brand' => 'Apple',
            'model_name' => 'iPhone 14',
            'slug' => 'apple-iphone-14',
            'stock' => 1,
            'low_stock_threshold' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.stock.index'))
            ->assertOk()
            ->assertSee('Manajemen Stok')
            ->assertSee('Produk Stok Nol')
            ->assertSee('Stok Habis');

        $this->actingAs($admin)
            ->get(route('admin.stock.movements'))
            ->assertOk()
            ->assertSee('Riwayat Mutasi Stok');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Peringatan Stok')
            ->assertSee('Produk Stok Nol');

        $this->actingAs($admin)
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Produk Stok Nol');

        $this->actingAs($admin)
            ->get(route('admin.products.edit', $outOfStock))
            ->assertOk()
            ->assertSee('Stok Produk (pcs)')
            ->assertSee('Batas Stok Menipis');

        $this->actingAs($admin)
            ->get(route('admin.device-models.index'))
            ->assertOk()
            ->assertSee('Stok Awal (pcs)')
            ->assertSee('iPhone 14')
            ->assertSee('Menipis');
    }

    public function test_stock_movement_history_lists_order_and_return_rows(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $product = $this->makeProduct(['name' => 'Produk Riwayat', 'stock' => 5]);
        $cart = Cart::create(['user_id' => $customer->id]);
        $this->addCartItem($cart, $product, 2);

        $this->actingAs($customer)->post(route('checkout.place'));
        $order = Order::latest('id')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.stock.movements'))
            ->assertOk()
            ->assertSee('Stok Keluar')
            ->assertSee($order->order_number)
            ->assertSee('-2');

        app(OrderService::class)->cancel($order, 'Uji pengembalian stok', $admin->id);

        $this->actingAs($admin)
            ->get(route('admin.stock.movements'))
            ->assertOk()
            ->assertSee('Pengembalian')
            ->assertSee('+2')
            ->assertSee('Uji pengembalian stok');

        $this->actingAs($admin)
            ->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee('Mutasi Stok Pesanan')
            ->assertSee('Pengembalian');
    }

    public function test_admin_cancelling_order_restocks_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $product = $this->makeProduct(['stock' => 5]);
        $cart = Cart::create(['user_id' => $customer->id]);
        $this->addCartItem($cart, $product, 2);

        $this->actingAs($customer)->post(route('checkout.place'));
        $order = Order::latest('id')->firstOrFail();
        $this->assertSame(3, $product->fresh()->stock);

        $this->actingAs($admin)
            ->patch(route('admin.orders.updateStatus', $order), [
                'status' => 'cancelled',
                'notes' => 'Stok tidak tersedia untuk produksi.',
            ])
            ->assertRedirect();

        $this->assertSame(5, $product->fresh()->stock);
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertNotNull($order->fresh()->stock_restored_at);
    }

    public function test_cart_quantity_is_capped_by_available_stock(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $product = $this->makeProduct(['stock' => 10]);
        $cart = Cart::create(['user_id' => $user->id]);
        $item = $this->addCartItem($cart, $product, 1);

        $this->actingAs($user)
            ->patch(route('cart.item.update', $item), ['quantity' => 11])
            ->assertSessionHasErrors('quantity');

        $this->assertSame(1, $item->fresh()->quantity);

        $this->actingAs($user)
            ->patch(route('cart.item.update', $item), ['quantity' => 10])
            ->assertRedirect();

        $this->assertSame(10, $item->fresh()->quantity);
    }

    public function test_checkout_deducts_stock_and_writes_audit_trail(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $product = $this->makeProduct(['stock' => 10]);
        $cart = Cart::create(['user_id' => $user->id]);
        $this->addCartItem($cart, $product, 3);

        $response = $this->actingAs($user)->post(route('checkout.place'));

        $order = Order::latest('id')->firstOrFail();

        $response->assertRedirect(route('payment.pending', ['order' => $order->order_number]));
        $this->assertSame(7, $product->fresh()->stock);
        $this->assertNotNull($order->fresh()->stock_deducted_at);
        $this->assertNull($order->fresh()->stock_restored_at);

        $movement = StockMovement::where('order_id', $order->id)->sole();
        $this->assertSame('out', $movement->type);
        $this->assertSame(-3, $movement->quantity);
        $this->assertSame(10, $movement->stock_before);
        $this->assertSame(7, $movement->stock_after);
        $this->assertSame($product->id, $movement->product_id);
        $this->assertSame(0, $cart->items()->count());

        $orderItem = $order->items()->sole();
        $this->assertSame($product->id, $orderItem->product_id);
    }

    public function test_checkout_rolls_back_completely_when_stock_changed(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $product = $this->makeProduct(['stock' => 5]);
        $cart = Cart::create(['user_id' => $user->id]);
        $this->addCartItem($cart, $product, 3);

        // Stok berubah setelah item masuk keranjang (mis. dibeli pengguna lain).
        $product->update(['stock' => 2]);

        $this->actingAs($user)
            ->post(route('checkout.place'))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHasErrors('stock');

        $this->assertSame(2, $product->fresh()->stock);
        $this->assertSame(0, Order::count());
        $this->assertSame(0, StockMovement::count());
        $this->assertSame(3, $cart->items()->sole()->quantity);
    }

    public function test_only_one_customer_can_buy_the_last_unit(): void
    {
        $product = $this->makeProduct(['stock' => 1]);

        $firstUser = User::factory()->create(['role' => 'customer']);
        $firstCart = Cart::create(['user_id' => $firstUser->id]);
        $this->addCartItem($firstCart, $product, 1);

        $secondUser = User::factory()->create(['role' => 'customer']);
        $secondCart = Cart::create(['user_id' => $secondUser->id]);
        $this->addCartItem($secondCart, $product, 1);

        $this->actingAs($firstUser)->post(route('checkout.place'));

        $this->actingAs($secondUser)
            ->post(route('checkout.place'))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHasErrors('stock');

        $this->assertSame(0, $product->fresh()->stock);
        $this->assertSame(1, Order::count());
        $this->assertSame(1, StockMovement::where('type', 'out')->count());
        $this->assertSame(1, $secondCart->fresh()->items()->count());
    }

    public function test_cancel_restores_stock_exactly_once(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $product = $this->makeProduct(['stock' => 5]);
        $cart = Cart::create(['user_id' => $user->id]);
        $this->addCartItem($cart, $product, 3);

        $this->actingAs($user)->post(route('checkout.place'));
        $order = Order::latest('id')->firstOrFail();

        $this->actingAs($user)
            ->post(route('account.orders.cancel', ['order' => $order->order_number]))
            ->assertRedirect(route('account.orders'));

        $this->assertSame(5, $product->fresh()->stock);
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertNotNull($order->fresh()->stock_restored_at);
        $this->assertSame(1, StockMovement::where('order_id', $order->id)->where('type', 'return')->count());

        // Idempoten: pembatalan kedua tidak menambah stok lagi.
        app(OrderService::class)->cancel($order->fresh(), 'Percobaan pembatalan kedua', $user->id);

        $this->assertSame(5, $product->fresh()->stock);
        $this->assertSame(1, StockMovement::where('order_id', $order->id)->where('type', 'return')->count());
    }

    public function test_expired_payment_command_cancels_order_and_restocks(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $product = $this->makeProduct(['stock' => 4]);
        $cart = Cart::create(['user_id' => $user->id]);
        $this->addCartItem($cart, $product, 2);

        $this->actingAs($user)->post(route('checkout.place'));
        $order = Order::latest('id')->firstOrFail();
        $this->assertSame(2, $product->fresh()->stock);

        $order->update(['va_expired_at' => now()->subMinute()]);

        $this->artisan('inventory:expire-unpaid-orders')->assertExitCode(0);

        $order->refresh();
        $this->assertSame('cancelled', $order->status);
        $this->assertSame(4, $product->fresh()->stock);
        $this->assertNotNull($order->stock_restored_at);

        $return = StockMovement::where('order_id', $order->id)->where('type', 'return')->sole();
        $this->assertSame(2, $return->quantity);
        $this->assertSame(2, $return->stock_before);
        $this->assertSame(4, $return->stock_after);

        $this->artisan('inventory:expire-unpaid-orders')->assertExitCode(0);
        $this->assertSame(4, $product->fresh()->stock);
    }

    public function test_admin_quick_adjust_updates_stock_and_logs_movement(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = $this->makeProduct(['stock' => 10]);

        $this->actingAs($admin)
            ->patch(route('admin.stock.adjust'), [
                'product_id' => $product->id,
                'target_type' => 'product',
                'target_id' => $product->id,
                'mode' => 'increment',
                'quantity' => 5,
                'notes' => 'Restock supplier',
            ])
            ->assertRedirect();

        $this->assertSame(15, $product->fresh()->stock);

        $movement = StockMovement::latest('id')->firstOrFail();
        $this->assertSame('in', $movement->type);
        $this->assertSame(5, $movement->quantity);
        $this->assertSame(10, $movement->stock_before);
        $this->assertSame(15, $movement->stock_after);
        $this->assertSame($admin->id, $movement->user_id);

        $this->actingAs($admin)
            ->patch(route('admin.stock.adjust'), [
                'product_id' => $product->id,
                'target_type' => 'product',
                'target_id' => $product->id,
                'mode' => 'decrement',
                'quantity' => 100,
            ])
            ->assertSessionHasErrors('quantity');

        $this->assertSame(15, $product->fresh()->stock);
    }

    public function test_admin_can_manage_and_decrement_variant_stock_from_product_edit(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = $this->makeProduct([
            'stock' => 20,
            'is_customizable' => true,
            'mockup_type' => 'shirt',
        ]);
        $variant = $product->variants()->create([
            'color_name' => 'Navy',
            'color_hex' => '#1E3A8A',
            'size' => 'XL',
            'sku' => 'UJI-NAVY-XL',
            'stock' => 8,
            'low_stock_threshold' => 2,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee('Kelola Stok Varian')
            ->assertSee('UJI-NAVY-XL')
            ->assertSee('Navy · XL')
            ->assertSee('−1', false)
            ->assertSee('+1', false);

        $this->actingAs($admin)
            ->patch(route('admin.stock.adjust'), [
                'product_id' => $product->id,
                'target_type' => 'variant',
                'target_id' => $variant->id,
                'mode' => 'decrement',
                'quantity' => 3,
                'notes' => 'Kurangi stok varian uji',
            ])
            ->assertRedirect();

        $this->assertSame(5, $variant->fresh()->stock);

        $movement = StockMovement::where('product_variant_id', $variant->id)->latest('id')->firstOrFail();
        $this->assertSame('out', $movement->type);
        $this->assertSame(-3, $movement->quantity);
        $this->assertSame(8, $movement->stock_before);
        $this->assertSame(5, $movement->stock_after);

        // Tidak boleh mengurangi melebihi stok yang tersedia.
        $this->actingAs($admin)
            ->patch(route('admin.stock.adjust'), [
                'product_id' => $product->id,
                'target_type' => 'variant',
                'target_id' => $variant->id,
                'mode' => 'decrement',
                'quantity' => 10,
            ])
            ->assertSessionHasErrors('quantity');

        $this->assertSame(5, $variant->fresh()->stock);
    }

    public function test_studio_refuses_to_save_out_of_stock_variant(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $product = $this->makeProduct([
            'stock' => 20,
            'is_customizable' => true,
            'mockup_type' => 'shirt',
        ]);
        $variant = $product->variants()->create([
            'color_name' => 'Hitam',
            'color_hex' => '#191C1D',
            'size' => 'L',
            'stock' => 0,
            'low_stock_threshold' => 3,
        ]);

        $this->actingAs($customer)
            ->post(route('studio.save'), [
                'product' => $product->slug,
                'variant_id' => $variant->id,
                'selected_color' => 'Hitam',
                'selected_size' => 'L',
            ])
            ->assertSessionHasErrors('variant_id');

        $this->assertSame(0, \App\Models\CartItem::count());
    }

    public function test_studio_refuses_device_with_zero_stock(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $product = $this->makeProduct([
            'stock' => 20,
            'is_customizable' => true,
            'requires_device_model' => true,
            'mockup_type' => 'phone-case',
        ]);
        $variant = $product->variants()->create([
            'color_name' => 'Hitam',
            'color_hex' => '#191C1D',
            'size' => 'One Size',
            'stock' => 10,
            'low_stock_threshold' => 2,
        ]);
        $device = DeviceModel::create([
            'brand' => 'Apple',
            'model_name' => 'iPhone 15 Pro',
            'slug' => 'apple-iphone-15-pro',
            'stock' => 0,
            'low_stock_threshold' => 2,
            'is_active' => true,
        ]);
        $product->deviceModels()->attach($device->id);

        $this->actingAs($customer)
            ->post(route('studio.save'), [
                'product' => $product->slug,
                'variant_id' => $variant->id,
                'device_model_id' => $device->id,
                'selected_color' => 'Hitam',
            ])
            ->assertSessionHasErrors('variant_id');

        $this->assertSame(0, \App\Models\CartItem::count());
    }

    public function test_cart_page_warns_and_blocks_checkout_when_stock_dropped(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $product = $this->makeProduct(['stock' => 2]);
        $cart = Cart::create(['user_id' => $user->id]);
        $this->addCartItem($cart, $product, 3);

        $this->actingAs($user)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Stok tersisa 2 pcs')
            ->assertSee('Perbaiki Jumlah Stok');
    }

    public function test_catalog_shows_out_of_stock_badge(): void
    {
        $this->makeProduct(['name' => 'Produk Habis', 'slug' => 'produk-habis', 'stock' => 0]);

        $this->get(route('catalog'))
            ->assertOk()
            ->assertSee('Stok Habis')
            ->assertSee('Produk Habis');
    }

    private function makeProduct(array $overrides = []): Product
    {
        $category = Category::firstOrCreate(
            ['slug' => 'test-category'],
            ['name' => 'Test Category', 'is_active' => true],
        );

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Produk Uji ' . Str::upper(Str::random(4)),
            'slug' => 'produk-uji-' . Str::lower(Str::random(8)),
            'description' => 'Produk untuk pengujian stok.',
            'base_price' => 50000,
            'min_order' => 1,
            'stock' => 10,
            'low_stock_threshold' => 3,
            'track_stock' => true,
            'is_active' => true,
            'is_customizable' => true,
            'mockup_type' => 'shirt',
        ], $overrides));
    }

    private function addCartItem(
        Cart $cart,
        Product $product,
        int $quantity,
        ?ProductVariant $variant = null,
        ?DeviceModel $device = null,
    ): \App\Models\CartItem {
        return $cart->items()->create([
            'product_id' => $product->id,
            'product_variant_id' => $variant?->id,
            'device_model_id' => $device?->id,
            'quantity' => $quantity,
            'product_snapshot' => [
                'name' => $product->name,
                'slug' => $product->slug,
                'unit_price' => $product->base_price,
                'color_name' => $variant?->color_name ?? 'Putih',
                'size' => $variant?->size,
                'device_brand' => $device?->brand,
                'device_model' => $device?->model_name,
                'mockup_type' => $product->mockup_type,
            ],
        ]);
    }
}
