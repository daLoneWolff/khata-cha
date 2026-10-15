<?php

namespace Tests\Feature;

use App\Actions\Shops\CreateShop;
use App\Livewire\Layout\GlobalSearch;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class GlobalSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_finds_own_records_with_links(): void
    {
        $user = User::factory()->create(['email' => 'ram@example.com']);
        $shop = app(CreateShop::class)->handle($user, 'ABC Kirana Store');
        $this->actingAs($user);

        $shop->products()->create([
            'category_id' => $shop->categories()->create(['name' => 'Snacks'])->id,
            'item_code' => 'NOD-001',
            'name' => 'Wai Wai Noodles',
            'primary_unit_id' => $shop->units()->first()->id,
            'default_selling_price' => '100',
            'default_purchase_price' => '80',
            'low_stock_threshold' => '0',
        ]);
        $shop->customers()->create(['name' => 'Noodle Fan', 'phone' => '9800000001']);

        $otherUser = User::factory()->create(['email' => 'other@example.com']);
        $otherShop = app(CreateShop::class)->handle($otherUser, 'Other Store');
        $otherShop->products()->create([
            'category_id' => $otherShop->categories()->create(['name' => 'Snacks'])->id,
            'item_code' => 'NOODLE-X',
            'name' => 'Noodle Competitor',
            'primary_unit_id' => $otherShop->units()->first()->id,
            'default_selling_price' => '100',
            'default_purchase_price' => '80',
            'low_stock_threshold' => '0',
        ]);

        $names = fn ($results) => collect($results)->pluck('name')->all();

        Livewire::test(GlobalSearch::class)
            ->set('searchQuery', 'nood')
            ->assertSet('searchResults', fn ($results) => in_array('Wai Wai Noodles', $names($results))
                && in_array('Noodle Fan', $names($results))
                && ! in_array('Noodle Competitor', $names($results)));

        Livewire::test(GlobalSearch::class)
            ->set('searchQuery', 'nood')
            ->assertSet('searchResults.0.url', fn ($url) => str_contains((string) $url, '/products/'));
    }

    public function test_short_query_returns_nothing(): void
    {
        $user = User::factory()->create(['email' => 'ram@example.com']);
        app(CreateShop::class)->handle($user, 'ABC Kirana Store');
        $this->actingAs($user);

        Livewire::test(GlobalSearch::class)
            ->set('searchQuery', 'x')
            ->assertSet('searchResults', []);
    }
}
