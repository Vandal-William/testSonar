<?php
/**
 * Calculate total price including VAT and discount.
 */
function calculateTotalPrice(
    float $price,
    int $pricingMode,
    float $discountPercent,
    bool $applyVat
): float {
    if ($price <= 0) {
        return 0.0;
    }

    $finalPrice = $price;

    if ($pricingMode === 1 && $discountPercent > 0) {
        $finalPrice -= $price * ($discountPercent / 100);
    }

    if ($pricingMode === 2 && $applyVat) {
        $finalPrice *= 1.20;
    }

    return $finalPrice;
}
