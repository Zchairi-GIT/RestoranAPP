<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadPaymentProofTest extends TestCase
{
    use RefreshDatabase;

    private function createOrderFor(
        User $user,
        string $paymentMethod = 'qris',
        string $status = 'pending',
        string $code = 'ORD-0001'
    ): Order {
        return Order::create([
            'order_code' => $code,
            'items' => '1x Nasi Goreng',
            'total' => 25000,
            'status' => $status,
            'payment_method' => $paymentMethod,
            'order_date' => now()->toDateString(),
            'user_id' => $user->id,
            'no_hp' => '081234567890',
            'pengiriman' => 'ambil_sendiri',
        ]);
    }

    public function test_upload_qris_payment_proof_succeeds(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'qris', 'pending');

        $response = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.upload_bukti', $order->id), [
                'bukti_pembayaran' => UploadedFile::fake()->image('qris.jpg'),
            ]);

        $response->assertRedirect('/pesanan-saya');
        $response->assertSessionHas('success');

        $order->refresh();
        $this->assertNotNull($order->bukti_pembayaran);
        Storage::disk('public')->assertExists($order->bukti_pembayaran);
        $this->assertDatabaseCount('notification', 1);
    }

    public function test_upload_transfer_payment_proof_succeeds(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'transfer', 'pending');

        $response = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.upload_bukti', $order->id), [
                'bukti_pembayaran' => UploadedFile::fake()->image('transfer.png'),
            ]);

        $response->assertRedirect('/pesanan-saya');
        $response->assertSessionHas('success');

        $order->refresh();
        $this->assertNotNull($order->bukti_pembayaran);
        Storage::disk('public')->assertExists($order->bukti_pembayaran);
        $this->assertDatabaseCount('notification', 1);
    }

    public function test_upload_tunai_payment_proof_is_rejected(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'tunai', 'pending');

        $response = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.upload_bukti', $order->id), [
                'bukti_pembayaran' => UploadedFile::fake()->image('cash.jpg'),
            ]);

        $response->assertRedirect('/pesanan-saya');
        $response->assertSessionHas('error');

        $order->refresh();
        $this->assertNull($order->bukti_pembayaran);
        $this->assertSame([], Storage::disk('public')->allFiles('bukti_pembayaran'));
        $this->assertDatabaseCount('notification', 0);
    }

    public function test_upload_on_invalid_order_status_is_rejected(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create(['role' => 'customer']);

        foreach (['cooking', 'ready', 'completed', 'diterima', 'dibatalkan'] as $index => $status) {
            $order = $this->createOrderFor($customer, 'qris', $status, 'ORD-000' . ($index + 2));

            $response = $this->actingAs($customer)
                ->from('/pesanan-saya')
                ->post(route('pelanggan.order.upload_bukti', $order->id), [
                    'bukti_pembayaran' => UploadedFile::fake()->image("proof-{$status}.jpg"),
                ]);

            $response->assertRedirect('/pesanan-saya');
            $response->assertSessionHas('error');

            $order->refresh();
            $this->assertNull($order->bukti_pembayaran);
        }

        $this->assertSame([], Storage::disk('public')->allFiles('bukti_pembayaran'));
        $this->assertDatabaseCount('notification', 0);
    }

    public function test_invalid_file_upload_is_rejected(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'qris', 'pending');

        // File bukan gambar (PDF)
        $responsePdf = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.upload_bukti', $order->id), [
                'bukti_pembayaran' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            ]);

        $responsePdf->assertRedirect('/pesanan-saya');
        $responsePdf->assertSessionHasErrors('bukti_pembayaran');

        // File terlalu besar (> 2048 KB)
        $responseLarge = $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.upload_bukti', $order->id), [
                'bukti_pembayaran' => UploadedFile::fake()->image('large.jpg')->size(3000),
            ]);

        $responseLarge->assertRedirect('/pesanan-saya');
        $responseLarge->assertSessionHasErrors('bukti_pembayaran');

        $order->refresh();
        $this->assertNull($order->bukti_pembayaran);
        $this->assertSame([], Storage::disk('public')->allFiles('bukti_pembayaran'));
        $this->assertDatabaseCount('notification', 0);
    }

    public function test_reupload_replaces_old_file_safely_without_orphan(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'transfer', 'pending');

        $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.upload_bukti', $order->id), [
                'bukti_pembayaran' => UploadedFile::fake()->image('first.jpg'),
            ])
            ->assertSessionHas('success');

        $order->refresh();
        $firstPath = $order->bukti_pembayaran;
        Storage::disk('public')->assertExists($firstPath);

        $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.upload_bukti', $order->id), [
                'bukti_pembayaran' => UploadedFile::fake()->image('second.png'),
            ])
            ->assertSessionHas('success');

        $order->refresh();
        $secondPath = $order->bukti_pembayaran;

        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);
        $this->assertCount(1, Storage::disk('public')->allFiles('bukti_pembayaran'));
    }

    public function test_old_file_is_not_deleted_when_new_upload_fails(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'qris', 'pending');

        // Unggahan pertama berhasil
        $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.upload_bukti', $order->id), [
                'bukti_pembayaran' => UploadedFile::fake()->image('original.jpg'),
            ])
            ->assertSessionHas('success');

        $order->refresh();
        $originalPath = $order->bukti_pembayaran;
        Storage::disk('public')->assertExists($originalPath);

        // Skenario 1: Upload baru gagal validasi (bukan gambar)
        $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.upload_bukti', $order->id), [
                'bukti_pembayaran' => UploadedFile::fake()->create('bad.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors('bukti_pembayaran');

        $order->refresh();
        $this->assertSame($originalPath, $order->bukti_pembayaran);
        Storage::disk('public')->assertExists($originalPath);

        // Skenario 2: Update database gagal saat upload baru
        Order::updating(function () {
            throw new \RuntimeException('Simulated database update failure');
        });

        try {
            $response = $this->actingAs($customer)
                ->from('/pesanan-saya')
                ->post(route('pelanggan.order.upload_bukti', $order->id), [
                    'bukti_pembayaran' => UploadedFile::fake()->image('replacement.jpg'),
                ]);

            $response->assertRedirect('/pesanan-saya');
            $response->assertSessionHas('error');
        } finally {
            Order::flushEventListeners();
        }

        $order->refresh();
        $this->assertSame($originalPath, $order->bukti_pembayaran);
        Storage::disk('public')->assertExists($originalPath);
        $this->assertCount(1, Storage::disk('public')->allFiles('bukti_pembayaran'));
    }

    public function test_admin_notification_is_not_sent_repeatedly_on_reupload(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'qris', 'pending');

        // Unggahan pertama mengirim 1 notifikasi
        $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.upload_bukti', $order->id), [
                'bukti_pembayaran' => UploadedFile::fake()->image('first.jpg'),
            ])
            ->assertSessionHas('success');

        $this->assertSame(1, Notification::count());

        // Unggahan ulang tidak mengirim notifikasi duplikat
        $this->actingAs($customer)
            ->from('/pesanan-saya')
            ->post(route('pelanggan.order.upload_bukti', $order->id), [
                'bukti_pembayaran' => UploadedFile::fake()->image('second.jpg'),
            ])
            ->assertSessionHas('success');

        $this->assertSame(1, Notification::count());
    }

    public function test_customer_cannot_upload_payment_proof_for_another_users_order(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($owner, 'qris', 'pending');

        $response = $this->actingAs($other)
            ->post(route('pelanggan.order.upload_bukti', $order->id), [
                'bukti_pembayaran' => UploadedFile::fake()->image('intruder.jpg'),
            ]);

        $response->assertNotFound();
        $order->refresh();
        $this->assertNull($order->bukti_pembayaran);
        $this->assertSame([], Storage::disk('public')->allFiles('bukti_pembayaran'));
        $this->assertDatabaseCount('notification', 0);
    }
}
