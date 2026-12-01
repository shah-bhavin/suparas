<div class="mx-auto max-w-[1200px] px-4 py-8">
    <h1 class="text-2xl font-extrabold text-gray-900 mb-6">Checkout</h1>

    @if($placedOrderNumber)
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-6 space-y-2">
            <h2 class="text-lg font-extrabold text-emerald-950">Order Placed Successfully</h2>
            <p class="text-sm text-emerald-900">
                Order Reference: <strong class="font-mono">{{ $placedOrderNumber }}</strong>
                • Grand Total: <strong>₹{{ number_format((float) $placedGrandTotal, 2) }}</strong>
            </p>
            <p class="text-xs text-emerald-800">
                Stock has been reserved and your order is recorded with status <strong>pending</strong>.
            </p>
            <div class="pt-3">
                <a href="{{ route('products.index') }}" class="inline-block rounded-lg bg-[#1A1A1A] text-white text-xs font-semibold px-5 py-2.5">
                    Continue Browsing
                </a>
            </div>
        </div>
    @else
        @if($errorMessage)
            <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-semibold text-red-800">
                {{ $errorMessage }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left: Delivery Pincode & Notes -->
            <div class="lg:col-span-7 rounded-2xl bg-white border border-stone-200 p-6 space-y-5 text-xs">
                <div>
                    <h2 class="text-base font-bold text-gray-900 mb-2">Delivery Pincode Verification</h2>
                    <div class="flex gap-2 max-w-sm">
                        <input
                            type="text"
                            wire:model="deliveryPincode"
                            maxlength="6"
                            placeholder="e.g. 390001"
                            class="flex-1 rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        >
                        <button
                            type="button"
                            wire:click="checkDeliveryPincode"
                            class="bg-[#1A1A1A] hover:bg-gray-800 text-white font-semibold px-4 py-2 rounded-lg"
                        >
                            Verify
                        </button>
                    </div>
                    @error('deliveryPincode') <p class="text-red-600 mt-1">{{ $message }}</p> @enderror

                    @if($pincodeCheck)
                        <div class="mt-3 rounded-lg border p-3 {{ $pincodeCheck['serviceable'] ? 'bg-emerald-50 border-emerald-200 text-emerald-950' : 'bg-amber-50 border-amber-200 text-amber-950' }}">
                            @if($pincodeCheck['serviceable'])
                                <p class="font-bold">{{ $pincodeCheck['zone_name'] }} — Charge: ₹{{ number_format((float) $pincodeCheck['delivery_charge'], 2) }}</p>
                                <p class="mt-0.5">Minimum Order: ₹{{ number_format((float) $pincodeCheck['min_order_amount'], 2) }}</p>
                            @else
                                <p class="font-bold">Pincode {{ $pincodeCheck['pincode'] }} is not serviceable.</p>
                            @endif
                        </div>
                    @endif
                </div>

                <div>
                    <label class="block font-semibold text-gray-900 mb-1">Order / Site Delivery Notes</label>
                    <textarea rows="3" wire:model="notes" placeholder="Site contact, unloading instruction, GST/PO note..." class="w-full rounded-lg border border-stone-300 px-3 py-2"></textarea>
                    @error('notes') <span class="text-red-600">{{ $message }}</span> @enderror
                </div>

                <button
                    type="button"
                    wire:click="placeOrder"
                    class="bg-primary hover:bg-primary-dark text-white font-bold px-7 py-3 rounded-lg text-sm"
                >
                    Confirm &amp; Place Order
                </button>
            </div>

            <!-- Right: Order Summary -->
            <div class="lg:col-span-5 rounded-2xl bg-white border border-stone-200 p-6 space-y-4 text-xs">
                <h2 class="text-base font-bold text-gray-900">Order Summary</h2>

                @forelse($items as $item)
                    <div class="flex items-start justify-between gap-3 py-2 border-b border-stone-100">
                        <div>
                            <p class="font-bold text-gray-900">{{ $item['name'] }}</p>
                            <p class="text-stone-500 font-mono">
                                {{ $item['sku'] }} • {{ $item['quantity'] }} × ₹{{ number_format((float) $item['applied_unit_price'], 2) }} ({{ strtoupper($item['pricing_mode']) }})
                            </p>
                            @unless($item['moq_met'])
                                <p class="text-amber-700 font-semibold">MOQ required: {{ $item['moq'] }}</p>
                            @endunless
                        </div>
                        <strong class="text-gray-900">₹{{ number_format((float) $item['line_total'], 2) }}</strong>
                    </div>
                @empty
                    <p class="text-stone-500 py-4">No items in cart.</p>
                @endforelse

                <div class="space-y-1.5 pt-2">
                    <div class="flex justify-between">
                        <span class="text-stone-500">Subtotal</span>
                        <strong class="text-gray-900">₹{{ number_format($subtotal, 2) }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-500">Delivery Charge</span>
                        <strong class="text-gray-900">₹{{ number_format($deliveryCharge, 2) }}</strong>
                    </div>
                    <div class="flex justify-between text-base pt-2 border-t border-stone-200">
                        <span class="font-extrabold text-gray-900">Grand Total</span>
                        <strong class="font-extrabold text-gray-900">₹{{ number_format($grandTotal, 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>