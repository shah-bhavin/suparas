<?php

namespace App\Livewire;

use App\Actions\Pricing\CalculateProductPriceAction;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class CartDrawer extends Component
{
    public bool $isOpen = false;

    /** @var array<int, array<string, mixed>> */
    public array $items = [];

    public function mount(): void
    {
        $this->refreshCart();
    }

    #[On('open-cart-drawer')]
    public function open(): void
    {
        $this->refreshCart();
        $this->isOpen = true;
    }

    public function close(): void
    {
        $this->isOpen = false;
    }

    #[On('cart-updated')]
    public function refreshCart(): void
    {
        $sessionCart = session()->get('suparas_cart', []);
        $priceAction = app(CalculateProductPriceAction::class);
        $user = Auth::user();
        $hydrated = [];

        foreach ($sessionCart as $key => $entry) {
            $variantId = (int) ($entry['variant_id'] ?? 0);
            $qty = max(1, (int) ($entry['qty'] ?? 1));

            $variant = ProductVariant::with(['product', 'quantityTiers'])->find($variantId);
            if (! $variant || ! $variant->is_active) {
                continue;
            }

            $calc = $priceAction->execute($variant, $qty, $user);

            $hydrated[] = [
                'cart_key' => (string) $key,
                'variant_id' => $variant->id,
                'sku' => $variant->sku,
                'slug' => $variant->product?->slug,
                'name' => ($variant->product?->name ?? 'Product') . ($variant->variant_name ? " ({$variant->variant_name})" : ''),
                'qty' => $qty,
                'moq' => $calc['moq'],
                'moq_met' => $calc['moq_met'],
                'pricing_mode' => $calc['pricing_mode'],
                'unit_price' => $calc['applied_unit_price'],
                'line_total' => $calc['line_subtotal'],
            ];
        }

        $this->items = $hydrated;
    }

    public function updateQty(string $cartKey, int $delta): void
    {
        $cart = session()->get('suparas_cart', []);
        if (! isset($cart[$cartKey])) {
            return;
        }

        $newQty = (int) ($cart[$cartKey]['qty'] ?? 1) + $delta;
        if ($newQty <= 0) {
            unset($cart[$cartKey]);
        } else {
            $cart[$cartKey]['qty'] = $newQty;
        }

        session()->put('suparas_cart', $cart);
        $this->refreshCart();
        $this->dispatch('cart-updated');
    }

    public function removeItem(string $cartKey): void
    {
        $cart = session()->get('suparas_cart', []);
        unset($cart[$cartKey]);
        session()->put('suparas_cart', $cart);
        $this->refreshCart();
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        $totalQty = (int) collect($this->items)->sum('qty');
        $subtotal = round((float) collect($this->items)->sum('line_total'), 2);

        return view('livewire.cart-drawer', [
            'totalQty' => $totalQty,
            'subtotal' => $subtotal,
        ]);
    }
}