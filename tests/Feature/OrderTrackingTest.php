<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OrderTrackingTest extends TestCase
{
    use RefreshDatabase;

    private function createOrderWithDate(User $user, string $status, string $code, $createdAt): Order
    {
        $order = Order::create([
            'order_code' => $code,
            'items' => '1x Nasi Goreng',
            'total' => 25000,
            'status' => $status,
            'payment_method' => 'qris',
            'order_date' => $createdAt->toDateString(),
            'user_id' => $user->id,
            'no_hp' => '081234567890',
            'pengiriman' => 'ambil_sendiri',
        ]);

        DB::table('menu_order')
            ->where('id', $order->id)
            ->update([
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

        return $order->fresh();
    }

    public function test_tracking_shows_active_orders_from_yesterday_and_excludes_completed_orders(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);

        $yesterday = now()->subDay();
        $today = now();

        $yesterdayPending = $this->createOrderWithDate($customer, 'pending', 'ORD-YEST-PENDING', $yesterday->copy()->subMinutes(30));
        $yesterdayCooking = $this->createOrderWithDate($customer, 'cooking', 'ORD-YEST-COOKING', $yesterday->copy()->subMinutes(20));
        $yesterdayReady = $this->createOrderWithDate($customer, 'ready', 'ORD-YEST-READY', $yesterday->copy()->subMinutes(10));
        $todayCompleted = $this->createOrderWithDate($customer, 'completed', 'ORD-TODAY-COMPLETED', $today);
        $yesterdayCompleted = $this->createOrderWithDate($customer, 'completed', 'ORD-YEST-COMPLETED', $yesterday);
        $todayCancelled = $this->createOrderWithDate($customer, 'dibatalkan', 'ORD-TODAY-CANCELLED', $today);
        $todayReceived = $this->createOrderWithDate($customer, 'diterima', 'ORD-TODAY-RECEIVED', $today);

        $response = $this->actingAs($admin)->get(route('order.tracking'));

        $response->assertOk();
        $response->assertViewIs('admin.order.tracking');
        $response->assertViewHas('orders', function ($orders) use (
            $yesterdayPending,
            $yesterdayCooking,
            $yesterdayReady,
            $todayCompleted,
            $yesterdayCompleted,
            $todayCancelled,
            $todayReceived
        ) {
            $ids = $orders->pluck('id')->all();

            return in_array($yesterdayPending->id, $ids, true)
                && in_array($yesterdayCooking->id, $ids, true)
                && in_array($yesterdayReady->id, $ids, true)
                && ! in_array($todayCompleted->id, $ids, true)
                && ! in_array($yesterdayCompleted->id, $ids, true)
                && ! in_array($todayCancelled->id, $ids, true)
                && ! in_array($todayReceived->id, $ids, true);
        });

        $response->assertSee('ORD-YEST-PENDING');
        $response->assertSee('ORD-YEST-COOKING');
        $response->assertSee('ORD-YEST-READY');
        $response->assertDontSee('ORD-TODAY-COMPLETED');
        $response->assertDontSee('ORD-YEST-COMPLETED');
        $response->assertDontSee('ORD-TODAY-CANCELLED');
        $response->assertDontSee('ORD-TODAY-RECEIVED');
    }
}
