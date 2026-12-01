<?php

namespace App\Livewire;

use App\Actions\Delivery\CheckPincodeServiceabilityAction;
use App\Actions\Order\PlaceOrderAction;
use App\Actions\Pricing\CalculateProductPriceAction;
use App\Models\Business;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CheckoutPage extends Component
{
    /** @var array<int, array<string, mixed>> */
    public array $items = [];

    public string $deliveryPincode = '';

    public string $notes = '';

    /** @var array<string, mixed>|null */
    public ?array $pincodeCheck = null;

    public ?string $placedOrderNumber = null;

    public ?float $placedGrandTotal = null;

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->loadCartItems();

        if (Auth::check() && Auth::user()->businessDetail?->pincode) {
            $this->deliveryPincode = (string) Auth::user()->businessDetail->pincode;
        }
    }

    public function loadCartItems(): void
    {
        $sessionCart = session()->get('suparas_cart', []);
        $priceAction = app(CalculateProductPriceAction::class);
        $user = Auth::user();
        $resolved = [];

        foreach ($sessionCart as $entry) {
            $variantId = (int) ($entry['variant_id'] ?? 0);
            $qty = max(1, (int) ($entry['qty'] ?? 1));

            $variant = ProductVariant::with(['product', 'quantityTiers'])->find($variantId);
            if (! $variant || ! $variant->is_active) {
                continue;
            }

            $calc = $priceAction->execute($variant, $qty, $user);

            $resolved[] = [
                'variant_id' => $variant->id,
                'sku' => $variant->sku,
                'name' => ($variant->product?->name ?? 'Product') . ($variant->variant_name ? " ({$variant->variant_name})" : ''),
                'quantity' => $qty,
                'moq' => $calc['moq'],
                'moq_met' => $calc['moq_met'],
                'pricing_mode' => $calc['pricing_mode'],
                'applied_unit_price' => $calc['applied_unit_price'],
                'line_total' => $calc['line_subtotal'],
            ];
        }

        $this->items = $resolved;
        $this->recheckPincode();
    }

    public function checkDeliveryPincode(CheckPincodeServiceabilityAction $action): void
    {
        $this->errorMessage = null;

        $this->validate([
            'deliveryPincode' => ['required', 'regex:/^[1-9][0-9]{5}$/'],
        ], [
            'deliveryPincode.required' => 'Delivery pincode is required.',
            'deliveryPincode.regex' => 'Enter a valid 6-digit pincode.',
        ]);

        $businessId = $this->resolveBusinessId();
        $subtotal = (float) collect($this->items)->sum('line_total');
        $this->pincodeCheck = $action->execute($businessId, $this->deliveryPincode, $subtotal);
    }

    public function recheckPincode(): void
    {
        if (preg_match('/^[1-9][0-9]{5}$/', trim($this->deliveryPincode))) {
            $businessId = $this->resolveBusinessId();
            $subtotal = (float) collect($this->items)->sum('line_total');
            $this->pincodeCheck = app(CheckPincodeServiceabilityAction::class)
                ->execute($businessId, $this->deliveryPincode, $subtotal);
        }
    }

    public function placeOrder(PlaceOrderAction $placeOrderAction): void
    {
        $this->errorMessage = null;

        $this->validate([
            'deliveryPincode' => ['required', 'regex:/^[1-9][0-9]{5}$/'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if (empty($this->items)) {
            $this->errorMessage = 'Your cart is empty.';
            return;
        }

        try {
            $businessId = $this->resolveBusinessId();

            $order = $placeOrderAction->execute($businessId, [
                'delivery_pincode' => trim($this->deliveryPincode),
                'notes' => $this->notes ?: null,
                'items' => array_map(fn (array $item) => [
                    'product_variant_id' => $item['variant_id'],
                    'quantity' => $item['quantity'],
                ], $this->items),
            ], Auth::user());

            session()->forget('suparas_cart');
            $this->items = [];
            $this->placedOrderNumber = (string) $order->order_number;
            $this->placedGrandTotal = (float) $order->grand_total;
            $this->dispatch('cart-updated');
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    private function resolveBusinessId(): int
    {
        return (int) (Business::where('slug', 'suparas')->value('id') ?? 1);
    }

    public function render()
    {
        $subtotal = round((float) collect($this->items)->sum('line_total'), 2);
        $serviceable = (bool) ($this->pincodeCheck['serviceable'] ?? false);
        $deliveryCharge = $serviceable ? round((float) ($this->pincodeCheck['delivery_charge'] ?? 0), 2) : 0.0;
        $grandTotal = round($subtotal + $deliveryCharge, 2);

        return view('livewire.checkout-page', [
            'subtotal' => $subtotal,
            'deliveryCharge' => $deliveryCharge,
            'grandTotal' => $grandTotal,
        ]);
    }
}