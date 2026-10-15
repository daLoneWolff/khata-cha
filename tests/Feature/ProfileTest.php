<?php

namespace Tests\Feature;

use App\Livewire\Profile\Show as ProfileShow;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_profile(): void
    {
        $this->get('/profile')->assertRedirect('/login');
    }

    public function test_profile_update_and_password_change(): void
    {
        $user = User::factory()->create(['password' => 'password123']);
        $this->actingAs($user);

        Livewire::test(ProfileShow::class)
            ->set('name', 'Ram Updated')
            ->set('phone', '9800000001')
            ->call('saveProfile')
            ->assertHasNoErrors();

        $user->refresh();
        $this->assertSame('Ram Updated', $user->name);
        $this->assertSame('9800000001', $user->phone);

        Livewire::test(ProfileShow::class)
            ->set('current_password', 'wrong')
            ->set('password', 'newpassword123')
            ->set('password_confirmation', 'newpassword123')
            ->call('savePassword')
            ->assertHasErrors('current_password');

        Livewire::test(ProfileShow::class)
            ->set('current_password', 'password123')
            ->set('password', 'newpassword123')
            ->set('password_confirmation', 'newpassword123')
            ->call('savePassword')
            ->assertHasNoErrors();

        $this->assertTrue(Hash::check('newpassword123', $user->refresh()->password));
    }
}
