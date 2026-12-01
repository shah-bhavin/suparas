<?php

namespace App\Actions\Order;

use App\Actions\Delivery\CheckPincodeServiceabilityAction;
use App\Actions\Pricing\CalculateProductPriceAction;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class PlaceOrderAction
{
    public function __construct(
        private readonly CalculateProductPriceAction $priceAction,
        private readonly CheckPincodeServiceabilityAction $pincodeAction,
    ) {}

    /**
     * @param  array{
     *   delivery_pincode: string,
     *   notes?: ?string,
     *   items: array<int, array{product_variant_id: int, quantity: int}>
     * }  $payload
     */
    public function execute(int $businessId, array $payload, ?User $user = null): Order
    {
        if (empty($payload['items'])) {
            throw new RuntimeException('Order must contain at least one item.');
        }

        return DB::transaction(function () use ($businessId, $payload, $user) {
            $defaultWarehouse = Warehouse::query()
                ->where('business_id', $businessId)
                ->where('is_active', true)
                ->orderByDesc('is_default')
                ->orderBy('id')
                ->first();

            if (! $defaultWarehouse) {
                throw new RuntimeException('No active warehouse configured for this business.');
            }

            $subtotal = 0.0;
            $pricingModeUsed = 'retail';
            $preparedItems = [];

            foreach ($payload['items'] as $rawItem) {
                $variantId = (int) ($rawItem['product_variant_id'] ?? 0);
                $qty = (int) ($rawItem['quantity'] ?? 0);

                /** @var ProductVariant|null $variant */
                $variant = ProductVariant::query()
                    ->with('product')
                    ->where('business_id', $businessId)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->find($variantId);

                if (! $variant || ! $variant->product || ! $variant->product->is_active) {
                    throw new RuntimeException("Selected product variant (#{$variantId}) is unavailable.");
                }

                $priceCalc = $this->priceAction->execute($variant, $qty, $user);

                if (! $priceCalc['moq_met']) {
                    throw new RuntimeException(
                        "SKU {$variant->sku} requires a minimum order quantity of {$priceCalc['moq']}."
                    );
                }

                /** @var WarehouseStock|null $stock */
                $stock = WarehouseStock::query()
                    ->where('warehouse_id', $defaultWarehouse->id)
                    ->where('product_variant_id', $variant->id)
                    ->lockForUpdate()
                    ->first();

                $sellableQty = $stock ? max(0, $stock->available_qty - $stock->reserved_qty) : 0;

                if ($sellableQty < $qty) {
                    throw new RuntimeException("Insufficient stock for SKU {$variant->sku}.");
                }

                $stock->update([
                    'reserved_qty' => $stock->reserved_qty + $qty,
                ]);

                if ($priceCalc['pricing_mode'] === 'dealer') {
                    $pricingModeUsed = 'dealer';
                }

                $subtotal += $priceCalc['line_subtotal'];

                $preparedItems[] = [
                    'product_variant_id' => $variant->id,
                    'sku' => $variant->sku,
                    'product_name' => $variant->product->name,
                    'variant_summary' => $variant->variant_name,
                    'quantity' => $qty,
                    'unit_price' => $priceCalc['applied_unit_price'],
                    'line_total' => $priceCalc['line_subtotal'],
                ];
            }

            $subtotal = round($subtotal, 2);
            $pinCheck = $this->pincodeAction->execute($businessId, $payload['delivery_pincode'], $subtotal);

            if (! $pinCheck['serviceable']) {
                throw new RuntimeException("Delivery is not available for pincode {$payload['delivery_pincode']}.");
            }

            if ($subtotal < $pinCheck['min_order_amount']) {
                throw new RuntimeException(
                    "Minimum order amount for zone {$pinCheck['zone_name']} is ₹{$pinCheck['min_order_amount']}."
                );
            }

            $deliveryCharge = round($pinCheck['delivery_charge'], 2);
            $grandTotal = round($subtotal + $deliveryCharge, 2);

            $order = Order::create([
                'business_id' => $businessId,
                'user_id' => $user?->id,
                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'pricing_mode' => $pricingModeUsed,
                'status' => 'pending',
                'payment_status' => 'pending',
                'delivery_pincode' => trim($payload['delivery_pincode']),
                'subtotal' => $subtotal,
                'discount_amount' => 0.00,
                'delivery_charge' => $deliveryCharge,
                'tax_amount' => 0.00,
                'grand_total' => $grandTotal,
                'notes' => $payload['notes'] ?? null,
            ]);

            foreach ($preparedItems as $item) {
                $order->items()->create($item);
            }

            return $order->load('items');
        });
    }
}