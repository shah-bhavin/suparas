<?php

namespace App\Actions\Pricing;

use App\Models\ProductVariant;
use App\Models\QuantityPriceTier;
use App\Models\User;
use InvalidArgumentException;

class CalculateProductPriceAction
{
    /**
     * @return array{
     *   sku: string,
     *   quantity: int,
     *   moq: int,
     *   moq_met: bool,
     *   pricing_mode: string,
     *   is_approved_dealer: bool,
     *   mrp: float,
     *   retail_unit_price: float,
     *   dealer_unit_price: float,
     *   applied_unit_price: float,
     *   line_subtotal: float
     * }
     */
    public function execute(ProductVariant $variant, int $quantity, ?User $user = null): array
    {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Quantity must be at least 1.');
        }

        $isApprovedDealer = $user?->customer_type === 'b2b'
            && $user->businessDetail?->isApprovedDealer() === true;

        $pricingMode = $isApprovedDealer ? 'dealer' : 'retail';
        $baseUnitPrice = $isApprovedDealer
            ? (float) $variant->dealer_price
            : (float) $variant->retail_price;

        $audienceCandidates = $isApprovedDealer ? ['dealer', 'all'] : ['b2c', 'all'];

        /** @var QuantityPriceTier|null $tier */
        $tier = QuantityPriceTier::query()
            ->where('product_variant_id', $variant->id)
            ->where('is_active', true)
            ->whereIn('audience_type', $audienceCandidates)
            ->where('min_qty', '<=', $quantity)
            ->where(function ($q) use ($quantity) {
                $q->whereNull('max_qty')
                    ->orWhere('max_qty', '>=', $quantity);
            })
            ->orderByDesc('min_qty')
            ->first();

        $appliedUnitPrice = $tier ? (float) $tier->unit_price : $baseUnitPrice;
        $moq = max(1, (int) $variant->moq);

        return [
            'sku' => $variant->sku,
            'quantity' => $quantity,
            'moq' => $moq,
            'moq_met' => $quantity >= $moq,
            'pricing_mode' => $pricingMode,
            'is_approved_dealer' => $isApprovedDealer,
            'mrp' => (float) $variant->mrp,
            'retail_unit_price' => (float) $variant->retail_price,
            'dealer_unit_price' => (float) $variant->dealer_price,
            'applied_unit_price' => round($appliedUnitPrice, 2),
            'line_subtotal' => round($appliedUnitPrice * $quantity, 2),
        ];
    }
}