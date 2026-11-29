<?php

namespace Tests\Feature;

use App\Services\Assistant\AiExtractor;
use App\Services\Assistant\Exceptions\AiExtractionException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AiExtractorTest extends TestCase
{
    use RefreshDatabase;

    private const GEMINI_URL = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key=test-gemini-key';

    private function configureKeys(): void
    {
        config()->set('assistant.ai.primary.key', 'test-gemini-key');
        config()->set('assistant.ai.primary.model', 'gemini-3.5-flash-lite');
    }

    private function storeBillImage(string $name = 'bill.png'): string
    {
        Storage::fake('local');

        // A valid 1x1 PNG; the fake image helper needs GD, which is not installed here.
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $path = 'assistant/test/'.$name;
        Storage::disk('local')->put($path, $png);

        return $path;
    }

    /** @return array<string, mixed> */
    private function billPayload(): array
    {
        return [
            'supplier_name' => 'ABC Wholesale',
            'bill_number' => 'BILL-123',
            'bill_date' => '2026-11-20',
            'due_date' => null,
            'lines' => [[
                'name' => 'Noodles',
                'quantity' => '२',
                'unit' => 'Box',
                'unit_price' => '१२००',
            ]],
            'total' => '२४००',
            'paid_amount' => '2400',
            'confidence' => 0.92,
            'notes' => 'Test bill',
        ];
    }

    public function test_gemini_vision_response_becomes_a_structured_purchase_draft(): void
    {
        $this->configureKeys();
        Http::preventStrayRequests();
        $path = $this->storeBillImage();
        $expectedImage = base64_encode((string) Storage::disk('local')->get($path));

        Http::fake([
            self::GEMINI_URL => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => json_encode($this->billPayload())]]],
                ]],
            ]),
        ]);

        $draft = app(AiExtractor::class)->extract([$path], 'Please record this supplier bill');

        $this->assertSame('ABC Wholesale', $draft->supplierName);
        $this->assertSame('BILL-123', $draft->billNumber);
        $this->assertSame('2026-11-20', $draft->billDate);
        $this->assertSame('2', $draft->lines[0]['quantity']);
        $this->assertSame('1200.00', $draft->lines[0]['unit_price']);
        $this->assertSame('2400.00', $draft->total);
        $this->assertSame(0.92, $draft->confidence);

        Http::assertSent(function (Request $request) use ($expectedImage) {
            $parts = data_get($request->data(), 'contents.0.parts', []);

            return count($parts) === 2
                && str_contains((string) data_get($parts, '0.text'), 'Please record this supplier bill')
                && data_get($parts, '1.inline_data.mime_type') === 'image/png'
                && data_get($parts, '1.inline_data.data') === $expectedImage;
        });
        Http::assertSentCount(1);
    }

    public function test_malformed_numbers_do_not_crash_extraction(): void
    {
        $this->configureKeys();
        Http::preventStrayRequests();
        $payload = $this->billPayload();
        $payload['lines'][0]['unit_price'] = '1e3';
        $payload['total'] = 'not-a-number';
        $payload['confidence'] = 'very sure';

        Http::fake([
            self::GEMINI_URL => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => json_encode($payload)]]],
                ]],
            ]),
        ]);

        $draft = app(AiExtractor::class)->extract([$this->storeBillImage()]);

        $this->assertSame('0.00', $draft->lines[0]['unit_price']);
        $this->assertSame('0.00', $draft->total);
        $this->assertSame(0.5, $draft->confidence);
    }

    public function test_throws_a_friendly_error_when_gemini_vision_fails(): void
    {
        $this->configureKeys();
        Http::preventStrayRequests();
        Http::fake([
            self::GEMINI_URL => Http::response(['error' => 'unavailable'], 500),
        ]);

        $this->expectException(AiExtractionException::class);
        $this->expectExceptionMessage('The bill could not be read automatically. Please enter the details manually.');

        app(AiExtractor::class)->extract([$this->storeBillImage()]);
    }

    public function test_rejects_an_empty_image_list_without_calling_a_provider(): void
    {
        $this->configureKeys();
        Http::preventStrayRequests();
        Http::fake();

        $this->expectException(AiExtractionException::class);
        $this->expectExceptionMessage('Attach at least one bill photo before extracting.');

        app(AiExtractor::class)->extract([]);
    }
}
