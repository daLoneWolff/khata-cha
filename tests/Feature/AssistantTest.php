<?php

namespace Tests\Feature;

use App\Actions\Products\CreateProduct;
use App\Actions\Shops\CreateShop;
use App\Livewire\Assistant\Index;
use App\Models\AssistantDraft;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AssistantTest extends TestCase
{
    use RefreshDatabase;

    private const GEMINI_URL = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key=test-gemini-key';

    private function makeShop(): array
    {
        $user = User::factory()->create(['email' => 'ram@example.com']);
        $shop = app(CreateShop::class)->handle($user, 'ABC Kirana Store');
        $shop->suppliers()->create(['name' => 'ABC Wholesale', 'phone' => '9841000009']);
        $this->actingAs($user);

        return [$user, $shop];
    }

    private function makeProduct(Shop $shop): Product
    {
        $box = $shop->units()->where('name', 'Box')->first();

        return app(CreateProduct::class)->handle($shop, [
            'item_code' => 'NOD-001',
            'name' => 'Noodles',
            'description' => null,
            'image_path' => null,
            'category_id' => $shop->categories()->firstOrCreate(['name' => 'Snacks'])->id,
            'primary_unit_id' => $box->id,
            'secondary_unit_id' => null,
            'conversion_rate' => null,
            'default_selling_price' => '1500',
            'default_purchase_price' => '1200',
            'low_stock_threshold' => '5',
            'opening_stock' => '0',
            'opening_unit_id' => $box->id,
        ]);
    }

    private function fakeBill(): File
    {
        // A valid 1x1 PNG; the fake image helper needs GD, which is not installed here.
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        return File::fake()->createWithContent('bill.png', $png);
    }

    /** @return array<string, mixed> */
    private function extractedBill(): array
    {
        return [
            'supplier_name' => 'ABC Wholesale',
            'bill_number' => 'BILL-123',
            'bill_date' => '2026-11-20',
            'due_date' => null,
            'lines' => [[
                'name' => 'Noodles',
                'quantity' => '2',
                'unit' => 'Box',
                'unit_price' => '1200',
            ]],
            'total' => '2400.00',
            'paid_amount' => '2400.00',
            'confidence' => 0.92,
            'notes' => null,
        ];
    }

    private function fakeSuccessfulAi(?string $payload = null): void
    {
        config()->set('assistant.ai.primary.key', 'test-gemini-key');
        config()->set('assistant.ai.primary.model', 'gemini-3.5-flash-lite');
        Http::preventStrayRequests();
        Http::fake([
            self::GEMINI_URL => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => $payload ?? json_encode($this->extractedBill())]]],
                ]],
            ]),
        ]);
    }

    private function fakeFailedAi(): void
    {
        config()->set('assistant.ai.primary.key', 'test-gemini-key');
        config()->set('assistant.ai.primary.model', 'gemini-3.5-flash-lite');
        Http::preventStrayRequests();
        Http::fake([
            self::GEMINI_URL => Http::response(['error' => 'unavailable'], 500),
        ]);
    }

    public function test_extracted_bill_creates_a_reviewable_draft_without_saving_a_purchase(): void
    {
        [$user, $shop] = $this->makeShop();
        $this->makeProduct($shop);
        Storage::fake('local');
        $this->fakeSuccessfulAi();

        Livewire::test(Index::class)
            ->set('uploads', [$this->fakeBill()])
            ->set('message', 'Record this supplier bill')
            ->call('send')
            ->assertSee('Review purchase draft')
            ->assertSet('step', 'chat');

        $draft = AssistantDraft::first();
        $this->assertNotNull($draft);
        $this->assertSame(AssistantDraft::STATUS_READY, $draft->status);
        $this->assertSame($user->id, $draft->user_id);
        $this->assertSame('ABC Wholesale', $draft->extracted['supplier_name']);
        $this->assertNotEmpty($draft->source_paths);
        $this->assertTrue(Storage::disk('local')->exists($draft->source_paths[0]));
        $this->assertSame(0, Purchase::count());
    }

    public function test_reviewed_draft_is_saved_only_after_manual_confirmation(): void
    {
        [, $shop] = $this->makeShop();
        $product = $this->makeProduct($shop);
        Storage::fake('local');
        $this->fakeSuccessfulAi();

        $component = Livewire::test(Index::class)
            ->set('uploads', [$this->fakeBill()])
            ->call('send');

        $draft = AssistantDraft::first();

        $component->call('openDraft', $draft->id)
            ->assertSet('step', 'review')
            ->assertSet('supplier_id', $shop->suppliers()->where('name', 'ABC Wholesale')->first()->id)
            ->assertSet('bill_date', '2026-11-20')
            ->assertSet('lines.0.product_id', $product->id)
            ->assertSet('lines.0.qty', '2')
            ->assertSet('lines.0.unit_price', '1200.00');

        $this->assertSame(0, Purchase::count());

        $component->call('confirmDraft')->assertSet('step', 'success');

        $purchase = Purchase::first();
        $this->assertNotNull($purchase);
        $this->assertSame('2400.00', (string) $purchase->total);
        $this->assertSame('PUR-'.str_pad((string) $purchase->id, 6, '0', STR_PAD_LEFT), $purchase->reference);
        $this->assertSame('2.0000', (string) $product->refresh()->current_stock);

        $draft->refresh();
        $this->assertSame(AssistantDraft::STATUS_SAVED, $draft->status);
        $this->assertSame('Purchase', $draft->linked_type);
        $this->assertSame($purchase->id, $draft->linked_id);
    }

    public function test_disabled_assistant_rejects_uploads_without_creating_a_draft(): void
    {
        [, $shop] = $this->makeShop();
        $this->makeProduct($shop);
        config()->set('assistant.enabled', false);
        Storage::fake('local');
        $this->fakeSuccessfulAi();

        Livewire::test(Index::class)
            ->set('uploads', [$this->fakeBill()])
            ->call('send')
            ->assertHasErrors('uploads')
            ->assertSee('The AI Record Assistant is disabled');

        $this->assertSame(0, AssistantDraft::count());
        Http::assertNothingSent();
    }

    public function test_failed_extraction_marks_the_draft_failed_and_saves_nothing(): void
    {
        [, $shop] = $this->makeShop();
        $this->makeProduct($shop);
        Storage::fake('local');
        $this->fakeFailedAi();

        Livewire::test(Index::class)
            ->set('uploads', [$this->fakeBill()])
            ->call('send')
            ->assertSee('The bill could not be read automatically');

        $draft = AssistantDraft::first();
        $this->assertNotNull($draft);
        $this->assertSame(AssistantDraft::STATUS_FAILED, $draft->status);
        $this->assertNotNull($draft->error_message);
        $this->assertSame(0, Purchase::count());
    }
}
