<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CancelOrderTest extends TestCase
{
    use RefreshDatabase;

    private function createOrderWithMenu(User $user, string $status = 'pending', int $stock = 5, int $qty = 2): array
    {
        $menu = Menu::create([
            'name' => 'Nasi Goreng',
            'category' => 'Makanan',
            'price' => 25000,
            'default_stock' => 10,
            'stock' => $stock,
        ]);

        $order = Order::create([
            'order_code' => 'ORD-0001',
            'items' => "{$qty}x Nasi Goreng",
            'total' => 25000 * $qty,
            'status' => $status,
            'payment_method' => 'qris',
            'order_date' => now()->toDateString(),
            'user_id' => $user->id,
            'no_hp' => '081234567890',
            'pengiriman' => 'ambil_sendiri',
        ]);

        OrderDetail::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'jumlah' => $qty,
            'harga' => 25000,
        ]);

        return [$order, $menu];
    }

    public function test_customer_can_cancel_pending_order_and_restore_stock_once(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        [$order, $menu] = $this->createOrderWithMenu($customer, 'pending', 5, 2);

        $firstResponse = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->put(route('pelanggan.order.cancel', $order->id), [
                'cancel_reason' => 'Salah pesan',
            ]);

        $firstResponse->assertRedirect('/pesanan-saya');
        $firstResponse->assertSessionHas('success');

        $this->assertDatabaseHas('menu_order', [
            'id' => $order->id,
            'status' => 'dibatalkan',
            'cancel_reason' => 'Salah pesan',
        ]);
        $this->assertDatabaseHas('menu', [
            'id' => $menu->id,
            'stock' => 7,
        ]);

        // Second cancel attempt must not restore stock again
        $secondResponse = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->put(route('pelanggan.order.cancel', $order->id), [
                'cancel_reason' => 'Coba batal lagi',
            ]);

        $secondResponse->assertRedirect('/pesanan-saya');
        $secondResponse->assertSessionHas('error');
        $this->assertDatabaseHas('menu', [
            'id' => $menu->id,
            'stock' => 7,
        ]);
    }

    public function test_customer_cannot_cancel_cooking_order(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        [$order, $menu] = $this->createOrderWithMenu($customer, 'cooking', 5, 2);

        $response = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->put(route('pelanggan.order.cancel', $order->id), [
                'cancel_reason' => 'Terlalu lama',
            ]);

        $response->assertRedirect('/pesanan-saya');
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('menu_order', [
            'id' => $order->id,
            'status' => 'cooking',
        ]);
        $this->assertDatabaseHas('menu', [
            'id' => $menu->id,
            'stock' => 5,
        ]);
    }

    public function test_customer_cannot_cancel_another_users_order(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        [$order, $menu] = $this->createOrderWithMenu($owner, 'pending', 5, 2);

        $response = $this->actingAs($other)
            ->put(route('pelanggan.order.cancel', $order->id), [
                'cancel_reason' => 'Iseng',
            ]);

        $response->assertNotFound();
        $this->assertDatabaseHas('menu_order', [
            'id' => $order->id,
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('menu', [
            'id' => $menu->id,
            'stock' => 5,
        ]);
    }
}
