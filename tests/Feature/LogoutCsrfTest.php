<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutCsrfTest extends TestCase
{
    use RefreshDatabase;

    private function enableRealCsrfMiddleware(): void
    {
        $this->app->singleton(ValidateCsrfToken::class, function ($app) {
            return new class($app, $app['encrypter']) extends ValidateCsrfToken
            {
                protected function runningUnitTests()
                {
                    return false;
                }
            };
        });
    }

    public function test_logout_using_post_succeeds(): void
    {
        $this->enableRealCsrfMiddleware();

        $user = User::factory()->create(['role' => 'customer']);

        $this->actingAs($user)->get(route('pelanggan.home'));
        $token = csrf_token();

        $response = $this->actingAs($user)
            ->post(route('logout'), ['_token' => $token]);

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_logout_using_get_is_rejected(): void
    {
        $user = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($user)
            ->get('/logout');

        $response->assertStatus(405);
        $this->assertAuthenticatedAs($user);
    }

    public function test_logout_without_csrf_token_is_rejected_with_active_csrf_middleware(): void
    {
        $this->enableRealCsrfMiddleware();

        $middleware = $this->app->make(ValidateCsrfToken::class);
        $this->assertFalse(
            in_array('/logout', $middleware->getExcludedPaths(), true),
            'Route /logout must not be excluded from CSRF protection.'
        );

        $user = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($user)
            ->post('/logout');

        $response->assertStatus(419);
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_session_ends_and_regenerates_after_logout(): void
    {
        $user = User::factory()->create(['role' => 'customer']);

        $this->actingAs($user)
            ->withSession(['cart' => [1 => ['name' => 'Nasi Goreng', 'quantity' => 1, 'price' => 25000]]]);

        $oldSessionId = session()->getId();
        $oldToken = session()->token();

        $response = $this->post(route('logout'), ['_token' => $oldToken]);

        $response->assertRedirect('/');
        $this->assertGuest();
        $this->assertNotSame($oldSessionId, session()->getId());
        $this->assertNotSame($oldToken, session()->token());
        $this->assertFalse(session()->has('cart'));
    }

    public function test_admin_logout_succeeds(): void
    {
        $this->enableRealCsrfMiddleware();

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('dashboard'));
        $token = csrf_token();

        $response = $this->actingAs($admin)
            ->post(route('logout'), ['_token' => $token]);

        $response->assertRedirect('/');
        $this->assertGuest();

        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_customer_logout_succeeds(): void
    {
        $this->enableRealCsrfMiddleware();

        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)->get(route('pelanggan.orders'));
        $token = csrf_token();

        $response = $this->actingAs($customer)
            ->post(route('logout'), ['_token' => $token]);

        $response->assertRedirect('/');
        $this->assertGuest();

        $this->get(route('pelanggan.orders'))->assertRedirect(route('login'));
    }
}
