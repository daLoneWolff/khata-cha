<?php

namespace App\Services\Assistant;

use App\Services\Assistant\Exceptions\AiExtractionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Reads purchase-bill photos directly with Gemini Vision and turns them into
 * a structured draft. Gemini never writes to the database — the user reviews
 * the draft and the existing CreatePurchase action saves it.
 */
class AiExtractor
{
    /** @var array<string, string> */
    private const MIME_BY_EXTENSION = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
        'heic' => 'image/heic',
        'heif' => 'image/heif',
    ];

    /**
     * @param  array<int, string>  $paths  Private-storage paths, relative to the local disk.
     */
    public function extract(array $paths, ?string $message = null): ExtractedPurchaseDraft
    {
        $paths = array_values(array_filter($paths, fn ($path) => is_string($path) && $path !== ''));
        if ($paths === []) {
            throw new AiExtractionException('Attach at least one bill photo before extracting.');
        }

        try {
            return $this->viaGemini($paths, $message);
        } catch (AiExtractionException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('Assistant: Gemini Vision extraction failed.', ['error' => $e->getMessage()]);

            throw new AiExtractionException(
                'The bill could not be read automatically. Please enter the details manually.',
                0,
                $e,
            );
        }
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function viaGemini(array $paths, ?string $message): ExtractedPurchaseDraft
    {
        $key = (string) config('assistant.ai.primary.key');
        if ($key === '') {
            throw new AiExtractionException('Gemini API key is not configured.');
        }

        $parts = [['text' => $this->prompt($message)]];
        foreach ($paths as $path) {
            $parts[] = [
                'inline_data' => [
                    'mime_type' => $this->mimeType($path),
                    'data' => base64_encode($this->imageContents($path)),
                ],
            ];
        }

        $model = (string) config('assistant.ai.primary.model');
        $response = Http::timeout((int) config('assistant.ai.timeout'))
            ->acceptJson()
            ->asJson()
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [['parts' => $parts]],
                'generationConfig' => [
                    'temperature' => 0,
                    'responseMimeType' => 'application/json',
                ],
            ]);

        $response->throw();

        $raw = $response->json('candidates.0.content.parts.0.text');
        if (! is_string($raw)) {
            throw new AiExtractionException('Gemini returned an unexpected response.');
        }

        return ExtractedPurchaseDraft::fromArray($this->parseJson($raw));
    }

    private function imageContents(string $path): string
    {
        $contents = Storage::disk('local')->get($path);
        if (! is_string($contents) || $contents === '') {
            throw new AiExtractionException('An attached bill image could not be read.');
        }

        return $contents;
    }

    private function mimeType(string $path): string
    {
        $extension = strtolower((string) pathinfo($path, PATHINFO_EXTENSION));
        $mime = self::MIME_BY_EXTENSION[$extension] ?? '';
        $allowed = (array) config('assistant.upload.mimes', []);

        if ($mime === '' || ! in_array($mime, $allowed, true)) {
            throw new AiExtractionException('Only JPG, PNG, WebP, HEIC and HEIF bill images can be read.');
        }

        return $mime;
    }

    private function parseJson(string $raw): array
    {
        $raw = trim($raw);
        $raw = preg_replace('/^```(?:json)?\s*/i', '', $raw) ?? $raw;
        $raw = preg_replace('/\s*```$/', '', $raw) ?? $raw;

        $data = json_decode($raw, true);
        if (! is_array($data)) {
            throw new AiExtractionException('The AI response was not valid JSON.');
        }

        return $data;
    }

    private function prompt(?string $message): string
    {
        $instruction = trim((string) $message);
        $instruction = $instruction === ''
            ? 'User note: none.'
            : 'User note: '.mb_substr($instruction, 0, 500);

        return <<<PROMPT
        You extract purchase-bill details for a small shop in Nepal from the attached bill image(s).
        Return ONLY a JSON object, no markdown and no explanation, with this exact shape:
        {"supplier_name":"","bill_number":"","bill_date":"YYYY-MM-DD","due_date":"","lines":[{"name":"","quantity":"1","unit":"","unit_price":"0.00"}],"total":"0.00","paid_amount":"0.00","confidence":0.0,"notes":""}

        Rules:
        - Read English, Nepali and Devanagari text visible on the bill.
        - Convert Devanagari digits (०-९) to ASCII digits.
        - Never invent a value. Use "" or null when something is unclear.
        - quantity and unit_price must be plain numeric strings without currency symbols.
        - confidence is a number from 0 to 1 showing how sure you are.
        - Include every item row visible on the bill.
        - If several images show the same bill, do not duplicate item rows.
        - Dates must be YYYY-MM-DD when possible.

        {$instruction}
        PROMPT;
    }
}
