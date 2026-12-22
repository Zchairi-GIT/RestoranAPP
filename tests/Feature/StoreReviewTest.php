<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreReviewTest extends TestCase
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

    public function test_customer_cannot_review_pending_order(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'pending');

        $response = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.review', $order->id), [
                'rating' => 5,
                'komentar' => 'Enak banget',
            ]);

        $response->assertRedirect('/pesanan-saya');
        $response->assertSessionHas('error');
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_customer_cannot_review_cooking_order(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'cooking');

        $response = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.review', $order->id), [
                'rating' => 4,
                'komentar' => 'Mantap',
            ]);

        $response->assertRedirect('/pesanan-saya');
        $response->assertSessionHas('error');
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_customer_cannot_review_cancelled_order(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'dibatalkan');

        $response = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.review', $order->id), [
                'rating' => 1,
                'komentar' => 'Batal',
            ]);

        $response->assertRedirect('/pesanan-saya');
        $response->assertSessionHas('error');
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_customer_can_review_received_order(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'diterima');

        $response = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.review', $order->id), [
                'rating' => 5,
                'komentar' => 'Pelayanan cepat dan enak!',
            ]);

        $response->assertRedirect('/pesanan-saya');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('reviews', [
            'user_id' => $customer->id,
            'order_id' => $order->id,
            'rating' => 5,
            'komentar' => 'Pelayanan cepat dan enak!',
        ]);
    }

    public function test_customer_can_review_completed_order(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'completed');

        $response = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.review', $order->id), [
                'rating' => 4,
                'komentar' => 'Bagus',
            ]);

        $response->assertRedirect('/pesanan-saya');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('reviews', [
            'user_id' => $customer->id,
            'order_id' => $order->id,
            'rating' => 4,
        ]);
    }

    public function test_customer_cannot_review_same_order_twice(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'diterima');

        Review::create([
            'user_id' => $customer->id,
            'order_id' => $order->id,
            'rating' => 5,
            'komentar' => 'Pertama',
        ]);

        $response = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.review', $order->id), [
                'rating' => 1,
                'komentar' => 'Kedua',
            ]);

        $response->assertRedirect('/pesanan-saya');
        $response->assertSessionHas('error');
        $this->assertDatabaseCount('reviews', 1);
    }

    public function test_customer_cannot_review_another_users_order(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($owner, 'diterima');

        $response = $this->actingAs($other)
            ->post(route('pelanggan.order.review', $order->id), [
                'rating' => 1,
                'komentar' => 'Spam',
            ]);

        $response->assertNotFound();
        $this->assertDatabaseCount('reviews', 0);
    }
}
