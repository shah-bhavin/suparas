<div>
    <!-- Trigger Button -->
    <button
        type="button"
        wire:click="open"
        class="inline-flex items-center gap-2 rounded-lg bg-[#1A1A1A] hover:bg-gray-800 text-white text-xs font-semibold px-3.5 py-2"
    >
        <span>Cart</span>
        <span class="rounded-full bg-primary px-2 py-0.5 text-[11px] font-bold text-white">
            {{ $totalQty }}
        </span>
    </button>

    @if($isOpen)
        <div class="fixed inset-0 z-50 flex justify-end bg-black/40">
            <div class="w-full max-w-md bg-white h-full shadow-2xl flex flex-col justify-between p-5 overflow-y-auto">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-stone-200">
                        <h2 class="text-base font-extrabold text-gray-900">Your Cart ({{ $totalQty }})</h2>
                        <button type="button" wire:click="close" class="text-xs font-bold text-stone-500 hover:text-gray-900">
                            Close ✕
                        </button>
                    </div>

                    <div class="mt-4 space-y-3 divide-y divide-stone-100">
                        @forelse($items as $item)
                            <div class="pt-3 first:pt-0 flex items-start justify-between gap-3 text-xs">
                                <div class="space-y-1">
                                    <p class="font-bold text-gray-900">{{ $item['name'] }}</p>
                                    <p class="font-mono text-[11px] text-stone-500">
                                        {{ $item['sku'] }} • ₹{{ number_format((float) $item['unit_price'], 2) }} ({{ strtoupper($item['pricing_mode']) }})
                                    </p>
                                    @unless($item['moq_met'])
                                        <p class="text-[11px] text-amber-700 font-semibold">MOQ required: {{ $item['moq'] }}</p>
                                    @endunless

                                    <div class="flex items-center gap-2 pt-1">
                                        <button
                                            type="button"
                                            wire:click="updateQty('{{ $item['cart_key'] }}', -1)"
                                            class="h-6 w-6 rounded border border-stone-300 font-bold hover:bg-stone-100"
                                        >-</button>
                                        <span class="font-bold px-1">{{ $item['qty'] }}</span>
                                        <button
                                            type="button"
                                            wire:click="updateQty('{{ $item['cart_key'] }}', 1)"
                                            class="h-6 w-6 rounded border border-stone-300 font-bold hover:bg-stone-100"
                                        >+</button>
                                        <button
                                            type="button"
                                            wire:click="removeItem('{{ $item['cart_key'] }}')"
                                            class="ml-2 text-red-600 hover:underline font-semibold"
                                        >Remove</button>
                                    </div>
                                </div>

                                <strong class="text-gray-900">₹{{ number_format((float) $item['line_total'], 2) }}</strong>
                            </div>
                        @empty
                            <p class="py-10 text-center text-xs text-stone-500">Your cart is currently empty.</p>
                        @endforelse
                    </div>
                </div>

                <div class="pt-4 border-t border-stone-200 space-y-3">
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-semibold text-stone-600">Subtotal</span>
                        <strong class="text-base font-extrabold text-gray-900">₹{{ number_format($subtotal, 2) }}</strong>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <a
                            href="{{ route('bulk-order') }}"
                            class="text-center rounded-lg border border-stone-300 hover:bg-stone-50 text-gray-900 text-xs font-semibold py-2.5"
                        >
                            Bulk / CSV
                        </a>
                        <a
                            href="{{ route('checkout') }}"
                            class="text-center rounded-lg bg-primary hover:bg-primary-dark text-white text-xs font-semibold py-2.5"
                        >
                            Proceed to Checkout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>