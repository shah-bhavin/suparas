<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class CartDrawer extends Component
{
    public bool $isOpen = false;

    /** @var array<int, array{sku: string, name: string, price: float, qty: int}> */
    public array $items = [];

    public function mount(): void
    {
        $this->items = session()->get('suparas_cart', []);
    }

    #[On('cart-updated')]
    public function refreshCart(): void
    {
        $this->items = session()->get('suparas_cart', []);
        $this->isOpen = true;
    }

    public function toggle(bool $open): void
    {
        $this->isOpen = $open;
    }

    public function incrementQty(string $sku): void
    {
        foreach ($this->items as &$item) {
            if ($item['sku'] === $sku) {
                $item['qty']++;
                break;
            }
        }
        unset($item);
        $this->persist();
    }

    public function decrementQty(string $sku): void
    {
        foreach ($this->items as $index => $item) {
            if ($item['sku'] === $sku) {
                if ($item['qty'] > 1) {
                    $this->items[$index]['qty']--;
                } else {
                    unset($this->items[$index]);
                    $this->items = array_values($this->items);
                }
                break;
            }
        }
        $this->persist();
    }

    private function persist(): void
    {
        session()->put('suparas_cart', $this->items);
    }

    public function getTotalCountProperty(): int
    {
        return array_sum(array_column($this->items, 'qty'));
    }

    public function getSubtotalProperty(): float
    {
        return array_reduce($this->items, fn ($sum, $i) => $sum + ((float) $i['price'] * (int) $i['qty']), 0.0);
    }

    public function render()
    {
        return view('livewire.cart-drawer');
    }
}