<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdateOrderStatusTest extends TestCase
{
    use RefreshDatabase;

    private function createOrder(User $customer, string $status, int $stock = 5, int $qty = 2): array
    {
        $menu = Menu::create([
            'name' => 'Ayam Bakar',
            'category' => 'Makanan',
            'price' => 30000,
            'default_stock' => 10,
            'stock' => $stock,
        ]);

        $order = Order::create([
            'order_code' => 'ORD-0002',
            'items' => "{$qty}x Ayam Bakar",
            'total' => 30000 * $qty,
            'status' => $status,
            'payment_method' => 'tunai',
            'order_date' => now()->toDateString(),
            'user_id' => $customer->id,
            'no_hp' => '081234567890',
            'pengiriman' => 'ambil_sendiri',
        ]);

        OrderDetail::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'jumlah' => $qty,
            'harga' => 30000,
        ]);

        return [$order, $menu];
    }

    public function test_admin_cannot_change_cancelled_order_to_completed(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        [$order, $menu] = $this->createOrder($customer, 'dibatalkan', 7, 2);

        $response = $this->actingAs($admin)
            ->from('/order')
            ->put(route('order.updateStatus', $order->id), [
                'status' => 'completed',
            ]);

        $response->assertRedirect('/order');
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('menu_order', [
            'id' => $order->id,
            'status' => 'dibatalkan',
        ]);
        $this->assertDatabaseHas('menu', [
            'id' => $menu->id,
            'stock' => 7,
        ]);
    }

    public function test_admin_cannot_revert_received_order_to_pending(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        [$order] = $this->createOrder($customer, 'diterima');

        $response = $this->actingAs($admin)
            ->from('/order')
            ->put(route('order.updateStatus', $order->id), [
                'status' => 'pending',
            ]);

        $response->assertRedirect('/order');
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('menu_order', [
            'id' => $order->id,
            'status' => 'diterima',
        ]);
    }

    public function test_admin_cannot_revert_cooking_order_back_to_pending(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        [$order] = $this->createOrder($customer, 'cooking');

        $response = $this->actingAs($admin)
            ->from('/order')
            ->put(route('order.updateStatus', $order->id), [
                'status' => 'pending',
            ]);

        $response->assertRedirect('/order');
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('menu_order', [
            'id' => $order->id,
            'status' => 'cooking',
        ]);
    }

    public function test_admin_can_advance_pending_order_to_cooking_and_cancel_with_stock_restore(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        [$order, $menu] = $this->createOrder($customer, 'pending', 5, 2);

        $cookingResponse = $this->actingAs($admin)
            ->from('/order')
            ->put(route('order.updateStatus', $order->id), [
                'status' => 'cooking',
            ]);

        $cookingResponse->assertRedirect('/order');
        $cookingResponse->assertSessionHas('success');
        $this->assertDatabaseHas('menu_order', [
            'id' => $order->id,
            'status' => 'cooking',
        ]);

        $cancelResponse = $this->actingAs($admin)
            ->from('/order')
            ->put(route('order.updateStatus', $order->id), [
                'status' => 'dibatalkan',
            ]);

        $cancelResponse->assertRedirect('/order');
        $cancelResponse->assertSessionHas('success');
        $this->assertDatabaseHas('menu_order', [
            'id' => $order->id,
            'status' => 'dibatalkan',
        ]);
        $this->assertDatabaseHas('menu', [
            'id' => $menu->id,
            'stock' => 7,
        ]);
    }
}
