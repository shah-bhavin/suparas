<div>
    <button
        type="button"
        wire:click="toggle(true)"
        class="flex items-center gap-2 border border-gray-300 rounded-md px-3 py-2 hover:bg-gray-50 bg-white"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        <span class="text-sm font-medium">Cart</span>
        <span class="bg-primary text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">
            {{ $this->totalCount }}
        </span>
    </button>

    @if($isOpen)
        <div class="fixed inset-0 bg-black/40 z-50" wire:click="toggle(false)"></div>

        <aside class="fixed top-0 right-0 h-full w-full max-w-md bg-white z-50 shadow-2xl flex flex-col">
            <div class="flex items-center justify-between p-4 border-b">
                <h3 class="font-bold text-lg">Your Cart</h3>
                <button type="button" wire:click="toggle(false)" class="p-2 hover:bg-gray-100 rounded text-sm">✕</button>
            </div>

            <div class="flex-1 overflow-y-auto p-4 divide-y">
                @forelse($items as $item)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-medium text-sm text-gray-900">{{ $item['name'] }}</p>
                            <p class="text-xs text-gray-500">SKU: {{ $item['sku'] }} • ₹{{ number_format($item['price'], 2) }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" wire:click="decrementQty('{{ $item['sku'] }}')" class="w-7 h-7 border rounded text-xs font-bold">-</button>
                            <span class="text-xs font-semibold w-5 text-center">{{ $item['qty'] }}</span>
                            <button type="button" wire:click="incrementQty('{{ $item['sku'] }}')" class="w-7 h-7 border rounded text-xs font-bold">+</button>
                        </div>
                    </div>
                @empty
                    <div class="py-16 text-center text-gray-400 text-sm">Cart is empty</div>
                @endforelse
            </div>

            <div class="border-t p-4 space-y-3 bg-white">
                <div class="flex justify-between font-bold text-lg">
                    <span>Subtotal</span>
                    <span>₹{{ number_format($this->subtotal, 2) }}</span>
                </div>
                <a href="{{ url('/checkout') }}" class="block w-full bg-primary hover:bg-primary-dark text-white font-semibold text-center py-3 rounded text-sm">
                    Proceed to Checkout
                </a>
                <p class="text-xs text-center text-gray-500">
                    Prices, MOQ, stock &amp; delivery charges are verified server-side.
                </p>
            </div>
        </aside>
    @endif
</div>