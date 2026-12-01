<?php

namespace App\Actions\Delivery;

use App\Models\ServiceablePincode;

class CheckPincodeServiceabilityAction
{
    /**
     * @return array{
     *   serviceable: bool,
     *   pincode: string,
     *   zone_name: ?string,
     *   delivery_charge: float,
     *   min_order_amount: float,
     *   free_delivery_threshold: ?float,
     *   estimated_delivery_text: ?string
     * }
     */
    public function execute(int $businessId, string $pincode, float $orderSubtotal = 0.0): array
    {
        $cleanPin = trim($pincode);

        $record = ServiceablePincode::query()
            ->with('zone')
            ->where('business_id', $businessId)
            ->where('pincode', $cleanPin)
            ->where('is_active', true)
            ->first();

        if (! $record || ! $record->zone || ! $record->zone->is_active) {
            return [
                'serviceable' => false,
                'pincode' => $cleanPin,
                'zone_name' => null,
                'delivery_charge' => 0.0,
                'min_order_amount' => 0.0,
                'free_delivery_threshold' => null,
                'estimated_delivery_text' => null,
            ];
        }

        $zone = $record->zone;
        $baseCharge = $record->override_charge !== null
            ? (float) $record->override_charge
            : (float) $zone->delivery_charge;

        $freeThreshold = $zone->free_delivery_threshold !== null
            ? (float) $zone->free_delivery_threshold
            : null;

        $finalCharge = ($freeThreshold !== null && $orderSubtotal >= $freeThreshold)
            ? 0.0
            : $baseCharge;

        return [
            'serviceable' => true,
            'pincode' => $cleanPin,
            'zone_name' => $zone->name,
            'delivery_charge' => round($finalCharge, 2),
            'min_order_amount' => (float) $zone->min_order_amount,
            'free_delivery_threshold' => $freeThreshold,
            'estimated_delivery_text' => $zone->estimated_delivery_text,
        ];
    }
}