<?php

namespace App\Services\Assistant;

use App\Services\Assistant\Exceptions\AiExtractionException;
use Carbon\Carbon;
use Throwable;

/**
 * Structured, reviewed-by-a-human purchase draft produced by the AI.
 * All money values stay decimal strings so they can be passed straight
 * into CreatePurchase without floating point drift.
 */
class ExtractedPurchaseDraft
{
    /** @param array<int, array{name: string, quantity: string, unit: string, unit_price: string}> $lines */
    public function __construct(
        public string $supplierName,
        public ?string $billNumber,
        public ?string $billDate,
        public ?string $dueDate,
        public array $lines,
        public string $total,
        public string $paidAmount,
        public float $confidence,
        public ?string $notes = null,
    ) {}

    public static function fromArray(array $data): self
    {
        $lines = [];
        foreach ($data['lines'] ?? [] as $line) {
            if (! is_array($line)) {
                continue;
            }

            $name = self::text($line['name'] ?? null);
            if ($name === '') {
                continue;
            }

            $lines[] = [
                'name' => $name,
                'quantity' => self::numeric($line['quantity'] ?? null) ?? '1',
                'unit' => self::text($line['unit'] ?? null),
                'unit_price' => self::money($line['unit_price'] ?? null),
            ];
        }

        if ($lines === []) {
            throw new AiExtractionException('The assistant could not find any item rows on this bill.');
        }

        $confidence = self::numeric($data['confidence'] ?? null);
        $confidence = $confidence === null ? 0.5 : (float) $confidence;

        return new self(
            supplierName: self::text($data['supplier_name'] ?? null),
            billNumber: self::nullableText($data['bill_number'] ?? null),
            billDate: self::date($data['bill_date'] ?? null),
            dueDate: self::date($data['due_date'] ?? null),
            lines: $lines,
            total: self::money($data['total'] ?? null),
            paidAmount: self::money($data['paid_amount'] ?? null),
            confidence: max(0.0, min(1.0, $confidence)),
            notes: self::nullableText($data['notes'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'supplier_name' => $this->supplierName,
            'bill_number' => $this->billNumber,
            'bill_date' => $this->billDate,
            'due_date' => $this->dueDate,
            'lines' => $this->lines,
            'total' => $this->total,
            'paid_amount' => $this->paidAmount,
            'confidence' => $this->confidence,
            'notes' => $this->notes,
        ];
    }

    private static function text(mixed $value): string
    {
        return is_scalar($value) ? trim((string) $value) : '';
    }

    private static function nullableText(mixed $value): ?string
    {
        $text = self::text($value);

        return $text === '' ? null : $text;
    }

    private static function numeric(mixed $value): ?string
    {
        $text = strtr(self::text($value), self::devanagariDigits());
        $text = str_replace([',', ' ', "\u{00A0}"], '', $text);

        // bcmath only accepts plain decimal notation, not values like "1e3".
        return preg_match('/^-?\d+(?:\.\d+)?$/', $text) === 1 ? $text : null;
    }

    private static function money(mixed $value): string
    {
        $number = self::numeric($value);

        return $number === null ? '0.00' : bcadd($number, '0', 2);
    }

    private static function date(mixed $value): ?string
    {
        $text = strtr(self::text($value), self::devanagariDigits());
        if ($text === '') {
            return null;
        }

        try {
            return Carbon::parse($text)->format('Y-m-d');
        } catch (Throwable) {
            return null;
        }
    }

    /** @return array<string, string> */
    private static function devanagariDigits(): array
    {
        return [
            '०' => '0', '१' => '1', '२' => '2', '३' => '3', '४' => '4',
            '५' => '5', '६' => '6', '७' => '7', '८' => '8', '९' => '9',
        ];
    }
}
