<?php

namespace App\Core;

use App\Models\Setting;

final class Pricing
{
    /**
     * Base single-session reference price used to scale multi-session packages
     * proportionally when a Yoga Type has its own per-session price.
     */
    public static function baseReferencePrice(): float
    {
        try {
            $stmt = Database::connection()->query(
                "SELECT p.price
                 FROM packages p
                 INNER JOIN service_types st ON st.id = p.service_type_id
                 WHERE p.is_active = 1 AND p.sessions_count = 1 AND st.slug = 'one-to-one'
                 ORDER BY p.price ASC, p.id ASC
                 LIMIT 1"
            );
            $row = $stmt->fetch();
            if ($row && (float) $row['price'] > 0) {
                return (float) $row['price'];
            }

            $stmt2 = Database::connection()->query(
                'SELECT price FROM packages WHERE is_active = 1 AND sessions_count = 1 ORDER BY price ASC, id ASC LIMIT 1'
            );
            $row2 = $stmt2->fetch();
            if ($row2 && (float) $row2['price'] > 0) {
                return (float) $row2['price'];
            }
        } catch (\Throwable $e) {
            // Fall back to default below
        }

        return (float) Setting::get('base_session_price', 1000);
    }

    /**
     * Computes the effective booking subtotal for a package given an optional
     * selected YogaType.
     */
    public static function adjustedPackagePrice(float $basePackagePrice, ?array $yogaType): float
    {
        if ($yogaType === null) {
            return round($basePackagePrice, 2);
        }

        $yogaPrice = (float) ($yogaType['price'] ?? 0);
        $reference = self::baseReferencePrice();

        if ($reference <= 0) {
            return round($yogaPrice, 2);
        }

        $scale = $yogaPrice / $reference;

        return round($basePackagePrice * $scale, 2);
    }
}
