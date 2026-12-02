<?php

namespace App\Support;

class PricingRules
{
    public const FREE_SHIP_THRESHOLD = 1500.00;
    public const SHIPPING_FEE = 99.00;
    public const DISCOUNT_CODE = 'FLPH10';
    public const DISCOUNT_RATE = 0.10;
    public const DEFAULT_SIZE = '50ml';

    public static function config(): array
    {
        return [
            'free_ship_threshold' => self::FREE_SHIP_THRESHOLD,
            'shipping_fee' => self::SHIPPING_FEE,
            'discount_code' => self::DISCOUNT_CODE,
            'discount_rate' => self::DISCOUNT_RATE,
            'default_size' => self::DEFAULT_SIZE,
        ];
    }

    public static function normalizeDiscountCode(?string $code): ?string
    {
        if ($code === null) {
            return null;
        }

        $normalized = strtoupper(trim($code));

        return $normalized === self::DISCOUNT_CODE ? self::DISCOUNT_CODE : null;
    }

    public static function calculate(float $subtotal, ?string $discountCode = null): array
    {
        $subtotal = round(max(0.0, $subtotal), 2);
        $appliedCode = self::normalizeDiscountCode($discountCode);
        $discountAmount = $appliedCode ? round($subtotal * self::DISCOUNT_RATE, 2) : 0.00;
        $shippingFee = ($subtotal <= 0.0 || $subtotal >= self::FREE_SHIP_THRESHOLD) ? 0.00 : self::SHIPPING_FEE;
        $total = round($subtotal - $discountAmount + $shippingFee, 2);

        return [
            'subtotal' => $subtotal,
            'discount_code' => $appliedCode,
            'discount_amount' => $discountAmount,
            'shipping_fee' => $shippingFee,
            'total' => $total,
        ];
    }
}
