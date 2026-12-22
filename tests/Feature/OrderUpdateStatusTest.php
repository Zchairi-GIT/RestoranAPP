<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderUpdateStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cancelling_order_restores_menu_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);

        $menu = Menu::create([
            'name' => 'Nasi Goreng',
            'category' => 'Makanan',
            'price' => 25000,
            'default_stock' => 10,
            'stock' => 7,
        ]);

        $order = Order::create([
            'order_code' => 'ORD-0001',
            'items' => '3x Nasi Goreng',
            'total' => 75000,
            'status' => 'pending',
            'payment_method' => 'qris',
            'order_date' => now()->toDateString(),
            'user_id' => $customer->id,
            'no_hp' => '081234567890',
            'pengiriman' => 'ambil_sendiri',
        ]);

        OrderDetail::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'jumlah' => 3,
            'harga' => 25000,
        ]);

        $response = $this->actingAs($admin)
            ->from('/order')
            ->put(route('order.updateStatus', $order->id), [
                'status' => 'dibatalkan',
            ]);

        $response->assertRedirect('/order');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('menu_order', [
            'id' => $order->id,
            'status' => 'dibatalkan',
        ]);
        $this->assertDatabaseHas('menu', [
            'id' => $menu->id,
            'stock' => 10,
        ]);
    }

    public function test_admin_cannot_update_already_cancelled_order_or_double_restore_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);

        $menu = Menu::create([
            'name' => 'Mie Ayam',
            'category' => 'Makanan',
            'price' => 20000,
            'default_stock' => 10,
            'stock' => 10,
        ]);

        $order = Order::create([
            'order_code' => 'ORD-0002',
            'items' => '2x Mie Ayam',
            'total' => 40000,
            'status' => 'dibatalkan',
            'payment_method' => 'tunai',
            'order_date' => now()->toDateString(),
            'user_id' => $customer->id,
            'no_hp' => '081234567890',
            'pengiriman' => 'ambil_sendiri',
        ]);

        OrderDetail::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'jumlah' => 2,
            'harga' => 20000,
        ]);

        $response = $this->actingAs($admin)
            ->from('/order')
            ->put(route('order.updateStatus', $order->id), [
                'status' => 'dibatalkan',
            ]);

        $response->assertRedirect('/order');
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('menu', [
            'id' => $menu->id,
            'stock' => 10,
        ]);
    }

    public function test_admin_updating_status_to_cooking_does_not_restore_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);

        $menu = Menu::create([
            'name' => 'Es Teh',
            'category' => 'Minuman',
            'price' => 5000,
            'default_stock' => 10,
            'stock' => 8,
        ]);

        $order = Order::create([
            'order_code' => 'ORD-0003',
            'items' => '2x Es Teh',
            'total' => 10000,
            'status' => 'pending',
            'payment_method' => 'tunai',
            'order_date' => now()->toDateString(),
            'user_id' => $customer->id,
            'no_hp' => '081234567890',
            'pengiriman' => 'ambil_sendiri',
        ]);

        OrderDetail::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'jumlah' => 2,
            'harga' => 5000,
        ]);

        $response = $this->actingAs($admin)
            ->from('/order')
            ->put(route('order.updateStatus', $order->id), [
                'status' => 'cooking',
            ]);

        $response->assertRedirect('/order');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('menu_order', [
            'id' => $order->id,
            'status' => 'cooking',
        ]);
        $this->assertDatabaseHas('menu', [
            'id' => $menu->id,
            'stock' => 8,
        ]);
    }
}
