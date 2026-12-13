<?php

namespace App\Models;

use App\Core\Env;
use App\Core\Model;

final class Tax extends Model
{
    protected static string $table = 'taxes';

    public static function activeOrdered(): array
    {
        try {
            return self::where(['is_active' => 1], 'sort_order ASC, id ASC');
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function allOrdered(): array
    {
        try {
            return self::all('is_active DESC, sort_order ASC, id ASC');
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Computes every active tax line and total tax for a given subtotal.
     * Falls back to `settings.tax_percent` if no rows exist in `taxes`.
     *
     * @return array{total_tax: float, breakdown: array<int, array<string, mixed>>}
     */
    public static function calculateForAmount(float $subtotal): array
    {
        $taxes = self::activeOrdered();
        $breakdown = [];
        $totalTax = 0.0;

        if (empty($taxes)) {
            // Only fall back to legacy tax_percent if the taxes table itself has zero rows
            $allTaxes = self::allOrdered();
            if (empty($allTaxes)) {
                $rate = (float) Setting::get('tax_percent', 5);
                $amt = round($subtotal * ($rate / 100), 2);
                return [
                    'total_tax' => $amt,
                    'breakdown' => [[
                        'id' => null,
                        'name' => 'Platform Tax',
                        'tax_type' => 'percent',
                        'rate' => $rate,
                        'amount' => $amt,
                    ]],
                ];
            }

            return ['total_tax' => 0.0, 'breakdown' => []];
        }

        foreach ($taxes as $tax) {
            $rate = (float) $tax['rate'];
            $amount = $tax['tax_type'] === 'flat'
                ? round($rate, 2)
                : round($subtotal * ($rate / 100), 2);

            $totalTax += $amount;
            $breakdown[] = [
                'id' => (int) $tax['id'],
                'name' => (string) $tax['name'],
                'tax_type' => (string) $tax['tax_type'],
                'rate' => $rate,
                'amount' => $amount,
            ];
        }

        return [
            'total_tax' => round($totalTax, 2),
            'breakdown' => $breakdown,
        ];
    }

    /**
     * Keeps legacy `settings.tax_percent` and `.env` TAX_PERCENT aligned with
     * the sum of active percentage taxes in `taxes`.
     */
    public static function syncLegacySetting(): void
    {
        $activeTaxes = self::activeOrdered();
        $percentSum = 0.0;

        foreach ($activeTaxes as $tax) {
            if ($tax['tax_type'] === 'percent') {
                $percentSum += (float) $tax['rate'];
            }
        }

        $formatted = rtrim(rtrim(number_format($percentSum, 2, '.', ''), '0'), '.');
        if ($formatted === '') {
            $formatted = '0';
        }

        Setting::set('tax_percent', $formatted);
        Env::update(['TAX_PERCENT' => $formatted]);
    }
}
