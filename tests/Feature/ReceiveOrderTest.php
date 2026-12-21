<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReceiveOrderTest extends TestCase
{
    use RefreshDatabase;

    private function createOrderFor(User $user, string $status, string $code = 'ORD-0001'): Order
    {
        return Order::create([
            'order_code' => $code,
            'items' => '1x Nasi Goreng',
            'total' => 25000,
            'status' => $status,
            'payment_method' => 'qris',
            'order_date' => now()->toDateString(),
            'user_id' => $user->id,
            'no_hp' => '081234567890',
            'pengiriman' => 'ambil_sendiri',
        ]);
    }

    public function test_customer_cannot_receive_pending_order(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'pending');

        $response = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->put(route('pelanggan.order.receive', $order->id));

        $response->assertRedirect('/pesanan-saya');
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('menu_order', [
            'id' => $order->id,
            'status' => 'pending',
        ]);
    }

    public function test_customer_cannot_receive_cooking_order(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'cooking');

        $response = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->put(route('pelanggan.order.receive', $order->id));

        $response->assertRedirect('/pesanan-saya');
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('menu_order', [
            'id' => $order->id,
            'status' => 'cooking',
        ]);
    }

    public function test_customer_cannot_receive_cancelled_order(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'dibatalkan');

        $response = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->put(route('pelanggan.order.receive', $order->id));

        $response->assertRedirect('/pesanan-saya');
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('menu_order', [
            'id' => $order->id,
            'status' => 'dibatalkan',
        ]);
    }

    public function test_customer_can_receive_ready_order(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'ready');

        $response = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->put(route('pelanggan.order.receive', $order->id));

        $response->assertRedirect('/pesanan-saya');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('menu_order', [
            'id' => $order->id,
            'status' => 'diterima',
        ]);
    }

    public function test_customer_can_receive_completed_order(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'completed');

        $response = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->put(route('pelanggan.order.receive', $order->id));

        $response->assertRedirect('/pesanan-saya');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('menu_order', [
            'id' => $order->id,
            'status' => 'diterima',
        ]);
    }

    public function test_customer_cannot_receive_another_users_order(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($owner, 'ready');

        $response = $this->actingAs($other)
            ->put(route('pelanggan.order.receive', $order->id));

        $response->assertNotFound();
        $this->assertDatabaseHas('menu_order', [
            'id' => $order->id,
            'status' => 'ready',
        ]);
    }
}
