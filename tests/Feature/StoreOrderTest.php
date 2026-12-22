<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_order_creates_unique_code_reduces_stock_and_clears_cart(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $menu = Menu::create([
            'name' => 'Nasi Goreng Spesial',
            'category' => 'Makanan',
            'price' => 25000,
            'default_stock' => 10,
            'stock' => 10,
        ]);

        $response = $this->actingAs($customer)
            ->withSession([
                'cart' => [
                    $menu->id => [
                        'name' => $menu->name,
                        'quantity' => 2,
                        'price' => $menu->price,
                    ],
                ],
            ])
            ->post(route('pelanggan.store_order'), [
                'no_hp' => '081234567890',
                'pengiriman' => 'diantar',
                'alamat' => 'Jl. Sudirman No. 1',
                'pembayaran' => 'qris',
            ]);

        $response->assertRedirect(route('pelanggan.orders'));
        $response->assertSessionHas('success');
        $response->assertSessionMissing('cart');

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertSame('ORD-' . str_pad($order->id, 4, '0', STR_PAD_LEFT), $order->order_code);
        $this->assertSame(60000, $order->total); // 2 * 25000 + 10000 ongkir

        $this->assertDatabaseHas('order_details', [
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'jumlah' => 2,
            'harga' => 25000,
        ]);
        $this->assertDatabaseHas('menu', [
            'id' => $menu->id,
            'stock' => 8,
        ]);
        $this->assertDatabaseHas('notification', [
            'title' => 'Pesanan Baru Masuk!',
        ]);
    }

    public function test_store_order_uses_latest_database_price_instead_of_stale_session_price(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $menu = Menu::create([
            'name' => 'Mie Ayam',
            'category' => 'Makanan',
            'price' => 30000, // Harga sudah naik di database
            'default_stock' => 5,
            'stock' => 5,
        ]);

        $response = $this->actingAs($customer)
            ->withSession([
                'cart' => [
                    $menu->id => [
                        'name' => $menu->name,
                        'quantity' => 2,
                        'price' => 15000, // Harga lama di session
                    ],
                ],
            ])
            ->post(route('pelanggan.store_order'), [
                'no_hp' => '081234567890',
                'pengiriman' => 'ambil_sendiri',
                'pembayaran' => 'tunai',
            ]);

        $response->assertRedirect(route('pelanggan.orders'));
        $this->assertDatabaseHas('menu_order', [
            'user_id' => $customer->id,
            'total' => 60000,
        ]);
        $this->assertDatabaseHas('order_details', [
            'menu_id' => $menu->id,
            'harga' => 30000,
        ]);
    }

    public function test_store_order_fails_cleanly_when_stock_is_insufficient(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $menu = Menu::create([
            'name' => 'Es Teh',
            'category' => 'Minuman',
            'price' => 5000,
            'default_stock' => 10,
            'stock' => 1,
        ]);

        $response = $this->actingAs($customer)
            ->from('/daftar-menu')
            ->withSession([
                'cart' => [
                    $menu->id => [
                        'name' => $menu->name,
                        'quantity' => 3,
                        'price' => $menu->price,
                    ],
                ],
            ])
            ->post(route('pelanggan.store_order'), [
                'no_hp' => '081234567890',
                'pengiriman' => 'ambil_sendiri',
                'pembayaran' => 'tunai',
            ]);

        $response->assertRedirect('/daftar-menu');
        $response->assertSessionHas('error');
        $response->assertSessionHas('cart');
        $this->assertDatabaseCount('menu_order', 0);
        $this->assertDatabaseHas('menu', [
            'id' => $menu->id,
            'stock' => 1,
        ]);
    }

    public function test_store_order_does_not_collide_with_existing_temp_order_code(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        Order::create([
            'order_code' => 'TEMP',
            'items' => '1x Menu Lama',
            'total' => 10000,
            'status' => 'pending',
            'payment_method' => 'tunai',
            'order_date' => now()->toDateString(),
            'user_id' => $customer->id,
        ]);

        $menu = Menu::create([
            'name' => 'Ayam Geprek',
            'category' => 'Makanan',
            'price' => 20000,
            'default_stock' => 5,
            'stock' => 5,
        ]);

        $response = $this->actingAs($customer)
            ->withSession([
                'cart' => [
                    $menu->id => [
                        'name' => $menu->name,
                        'quantity' => 1,
                        'price' => $menu->price,
                    ],
                ],
            ])
            ->post(route('pelanggan.store_order'), [
                'no_hp' => '081234567890',
                'pengiriman' => 'ambil_sendiri',
                'pembayaran' => 'qris',
            ]);

        $response->assertRedirect(route('pelanggan.orders'));
        $response->assertSessionHas('success');
        $this->assertDatabaseCount('menu_order', 2);
    }
}
