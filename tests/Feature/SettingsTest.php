<?php

namespace Tests\Feature;

use App\Actions\Shops\CreateShop;
use App\Livewire\Settings\Categories;
use App\Livewire\Settings\ShopSettings;
use App\Livewire\Settings\Units;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    private function makeShop(string $email = 'ram@example.com'): Shop
    {
        $user = User::factory()->create(['email' => $email]);

        return app(CreateShop::class)->handle($user, 'ABC Kirana Store');
    }

    public function test_shop_starts_with_seeded_defaults(): void
    {
        $shop = $this->makeShop();

        $this->assertSame(10, $shop->units()->count());
        $this->assertSame(3, $shop->paymentMethods()->count());
        $this->assertSame(11, $shop->expenseCategories()->count());
        $this->assertSame(0, $shop->categories()->count());
    }

    public function test_add_and_rename_category(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);

        Livewire::test(Categories::class)
            ->set('newName', 'Grains')
            ->call('add')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('categories', ['shop_id' => $shop->id, 'name' => 'Grains']);

        $category = $shop->categories()->first();

        Livewire::test(Categories::class)
            ->call('startEdit', $category->id)
            ->set('editName', 'Food Grains')
            ->call('saveEdit')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('categories', ['shop_id' => $shop->id, 'name' => 'Food Grains']);
    }

    public function test_duplicate_category_name_rejected(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);

        Livewire::test(Categories::class)
            ->set('newName', 'Grains')
            ->call('add')
            ->assertHasNoErrors();

        Livewire::test(Categories::class)
            ->set('newName', 'Grains')
            ->call('add')
            ->assertHasErrors('newName');
    }

    public function test_category_used_by_product_cannot_be_deleted(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);

        $category = $shop->categories()->create(['name' => 'Grains']);
        $unit = $shop->units()->first();
        $shop->products()->create([
            'category_id' => $category->id,
            'item_code' => 'RIC-001',
            'name' => 'Rice',
            'primary_unit_id' => $unit->id,
            'default_selling_price' => '100',
            'default_purchase_price' => '80',
            'low_stock_threshold' => '0',
        ]);

        Livewire::test(Categories::class)
            ->call('remove', $category->id);

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_unused_unit_can_be_deleted_but_used_cannot(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);

        $free = $shop->units()->create(['name' => 'Crate']);

        Livewire::test(Units::class)->call('remove', $free->id);
        $this->assertDatabaseMissing('units', ['id' => $free->id]);

        $used = $shop->units()->where('name', 'Box')->first();
        $shop->products()->create([
            'category_id' => $shop->categories()->create(['name' => 'Snacks'])->id,
            'item_code' => 'NOD-001',
            'name' => 'Noodles',
            'primary_unit_id' => $used->id,
            'default_selling_price' => '100',
            'default_purchase_price' => '80',
            'low_stock_threshold' => '0',
        ]);

        Livewire::test(Units::class)->call('remove', $used->id);
        $this->assertDatabaseHas('units', ['id' => $used->id]);
    }

    public function test_labels_are_isolated_per_shop(): void
    {
        $shopA = $this->makeShop('a@example.com');
        $shopB = $this->makeShop('b@example.com');
        $this->actingAs($shopA->user);

        Livewire::test(Categories::class)
            ->assertDontSee('Shop B Only')
            ->set('newName', 'Shop A Only')
            ->call('add')
            ->assertSee('Shop A Only');

        $shopB->categories()->create(['name' => 'Shop B Only']);

        Livewire::test(Categories::class)->assertDontSee('Shop B Only');
    }

    public function test_shop_settings_save(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);

        Livewire::test(ShopSettings::class)
            ->set('name', 'New Name Store')
            ->set('phone', '9851000001')
            ->set('address', 'New Road')
            ->call('save')
            ->assertHasNoErrors();

        $shop->refresh();
        $this->assertSame('New Name Store', $shop->name);
        $this->assertSame('NPR', $shop->currency);
    }
}
