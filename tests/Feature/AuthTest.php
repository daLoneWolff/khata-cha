<?php

namespace Tests\Feature;

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_registration_creates_user_shop_and_defaults(): void
    {
        Livewire::test(Register::class)
            ->set('name', 'Ram Sharma')
            ->set('shop_name', 'ABC Kirana Store')
            ->set('email', 'ram@example.com')
            ->set('phone', '9841000001')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('register')
            ->assertRedirect(route('dashboard'));

        $user = User::where('email', 'ram@example.com')->first();
        $this->assertNotNull($user);
        $this->assertAuthenticatedAs($user);

        $shop = $user->shop;
        $this->assertNotNull($shop);
        $this->assertSame('ABC Kirana Store', $shop->name);
        $this->assertSame('NPR', $shop->currency);
        $this->assertSame('Asia/Kathmandu', $shop->timezone);
        $this->assertSame(10, $shop->units()->count());
        $this->assertSame(3, $shop->paymentMethods()->count());
        $this->assertSame(11, $shop->expenseCategories()->count());
    }

    public function test_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'ram@example.com',
            'password' => 'password123',
        ]);

        Livewire::test(Login::class)
            ->set('email', 'ram@example.com')
            ->set('password', 'password123')
            ->call('login')
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_with_wrong_password_fails(): void
    {
        User::factory()->create([
            'email' => 'ram@example.com',
            'password' => 'password123',
        ]);

        Livewire::test(Login::class)
            ->set('email', 'ram@example.com')
            ->set('password', 'wrong-password')
            ->call('login')
            ->assertHasErrors('email');

        $this->assertGuest();
    }
}
