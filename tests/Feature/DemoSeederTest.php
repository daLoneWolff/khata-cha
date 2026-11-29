<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_production_seeder_creates_nothing_without_opt_in(): void
    {
        $this->app->instance('env', 'production');
        Config::set('app.demo_seed_enabled', false);

        $exitCode = Artisan::call('db:seed', [
            '--class' => DemoSeeder::class,
            '--force' => true,
        ]);

        $this->assertSame(0, $exitCode);
        $this->assertStringContainsString('Demo seeder skipped in production', Artisan::output());
        $this->assertDatabaseMissing('users', ['email' => DemoSeeder::EMAIL]);
    }

    public function test_production_seeder_creates_demo_shop_when_opted_in(): void
    {
        $this->app->instance('env', 'production');
        Config::set('app.demo_seed_enabled', true);

        Artisan::call('db:seed', [
            '--class' => DemoSeeder::class,
            '--force' => true,
        ]);

        $user = User::where('email', DemoSeeder::EMAIL)->firstOrFail();

        $this->assertModelExists($user);
        $this->assertNotNull($user->shop);
        $this->assertDatabaseHas('products', ['shop_id' => $user->shop->id]);
    }
}
