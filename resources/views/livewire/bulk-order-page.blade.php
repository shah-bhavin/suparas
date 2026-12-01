<div class="mx-auto max-w-[1400px] px-4 py-6 space-y-6">
    <div class="rounded-2xl bg-white border border-stone-200 p-6">
        <h1 class="text-2xl font-extrabold text-gray-900">Bulk Ordering &amp; BOQ / CSV Upload</h1>
        <p class="text-sm text-stone-600 mt-1">
            Quickly add items by SKU or upload a CSV (<code class="font-mono">sku,quantity</code>). Both Retail and Dealer unit rates are visible; dealer checkout requires an approved B2B account.
        </p>

        @if($statusMessage)
            <div class="mt-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-2.5 text-xs font-semibold text-emerald-900">
                {{ $statusMessage }}
            </div>
        @endif

        <div class="mt-5 grid gap-6 md:grid-cols-2">
            <!-- Quick Add by SKU -->
            <div class="rounded-xl bg-[#F8F5F0] border border-stone-200 p-4">
                <h2 class="text-sm font-bold text-gray-900 mb-3">Quick Add by SKU / Product Name</h2>
                <div class="flex flex-wrap gap-2">
                    <input
                        type="text"
                        wire:model="skuSearch"
                        wire:keydown.enter="addBySku"
                        placeholder="e.g. SUP-TDS-12-ZP"
                        class="flex-1 min-w-[180px] rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm"
                    >
                    <input
                        type="number"
                        wire:model="addQty"
                        min="1"
                        class="w-24 rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-center"
                    >
                    <button
                        type="button"
                        wire:click="addBySku"
                        class="bg-primary hover:bg-primary-dark text-white text-sm font-semibold px-4 py-2 rounded-lg"
                    >
                        Add Item
                    </button>
                </div>
            </div>

            <!-- CSV Upload -->
            <div class="rounded-xl bg-[#F8F5F0] border border-stone-200 p-4">
                <h2 class="text-sm font-bold text-gray-900 mb-2">Upload CSV File (sku, quantity)</h2>
                <input type="file" wire:model="csvFile" accept=".csv,.txt" class="block w-full text-xs text-stone-700">
                @error('csvFile') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                @if(!empty($importMessages))
                    <ul class="mt-2 space-y-1 text-[11px] text-amber-900 list-disc pl-4">
                        @foreach($importMessages as $msg)
                            <li>{{ $msg }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>

    <!-- Bulk Rows Table -->
    <div class="rounded-2xl bg-white border border-stone-200 p-6 overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-stone-200 text-stone-500 uppercase">
                    <th class="py-2.5 pr-3">SKU</th>
                    <th class="py-2.5 px-3">Product / Variant</th>
                    <th class="py-2.5 px-3">MOQ</th>
                    <th class="py-2.5 px-3">Retail Rate</th>
                    <th class="py-2.5 px-3">Dealer Rate</th>
                    <th class="py-2.5 px-3">Qty</th>
                    <th class="py-2.5 px-3">Applied Rate</th>
                    <th class="py-2.5 px-3 text-right">Subtotal</th>
                    <th class="py-2.5 pl-3 text-right">Remove</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($rows as $index => $row)
                    <tr>
                        <td class="py-3 pr-3 font-mono font-bold text-gray-900">{{ $row['sku'] }}</td>
                        <td class="py-3 px-3">
                            <span class="font-semibold text-gray-900">{{ $row['name'] }}</span>
                            @unless($row['moq_met'])
                                <span class="block text-[11px] text-amber-700 font-medium">Below MOQ ({{ $row['moq'] }})</span>
                            @endunless
                        </td>
                        <td class="py-3 px-3">{{ $row['moq'] }}</td>
                        <td class="py-3 px-3">₹{{ number_format((float) $row['retail_unit_price'], 2) }}</td>
                        <td class="py-3 px-3 text-amber-800 font-semibold">₹{{ number_format((float) $row['dealer_unit_price'], 2) }}</td>
                        <td class="py-3 px-3">
                            <input
                                type="number"
                                min="1"
                                value="{{ $row['quantity'] }}"
                                wire:change="updateRowQty({{ $index }}, $event.target.value)"
                                class="w-20 rounded border border-stone-300 px-2 py-1 text-center"
                            >
                        </td>
                        <td class="py-3 px-3 font-bold">₹{{ number_format((float) $row['applied_unit_price'], 2) }}</td>
                        <td class="py-3 px-3 text-right font-extrabold text-gray-900">₹{{ number_format((float) $row['line_subtotal'], 2) }}</td>
                        <td class="py-3 pl-3 text-right">
                            <button type="button" wire:click="removeRow({{ $index }})" class="text-red-600 hover:underline font-semibold">
                                Remove
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="py-8 text-center text-stone-500">
                            No items added yet. Use SKU search or upload a CSV file above.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if(!empty($rows))
            <div class="mt-5 pt-4 border-t border-stone-200 flex flex-wrap items-center justify-between gap-4">
                <p class="text-base font-extrabold text-gray-900">
                    Estimated Bulk Total: ₹{{ number_format((float) $grandTotal, 2) }}
                </p>
                <button
                    type="button"
                    wire:click="moveBulkRowsToCart"
                    class="bg-[#1A1A1A] hover:bg-gray-800 text-white text-xs font-semibold px-5 py-2.5 rounded-lg"
                >
                    Move All to Cart
                </button>
            </div>
        @endif
    </div>

    <!-- Bulk Enquiry Submission Form -->
    <div class="rounded-2xl bg-white border border-stone-200 p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-3">Submit Bulk Order Enquiry / BOQ</h2>
        <div class="grid sm:grid-cols-3 gap-4 text-xs">
            <div>
                <label class="block font-semibold mb-1">Your / Firm Contact Name *</label>
                <input type="text" wire:model="customerName" class="w-full rounded-lg border border-stone-300 px-3 py-2">
                @error('customerName') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block font-semibold mb-1">Phone / WhatsApp *</label>
                <input type="text" wire:model="customerPhone" class="w-full rounded-lg border border-stone-300 px-3 py-2">
                @error('customerPhone') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block font-semibold mb-1">Email</label>
                <input type="email" wire:model="customerEmail" class="w-full rounded-lg border border-stone-300 px-3 py-2">
                @error('customerEmail') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="sm:col-span-3">
                <label class="block font-semibold mb-1">Project / Delivery Notes</label>
                <textarea rows="2" wire:model="projectNotes" class="w-full rounded-lg border border-stone-300 px-3 py-2"></textarea>
            </div>
        </div>
        <button
            type="button"
            wire:click="submitBulkEnquiry"
            class="mt-4 bg-primary hover:bg-primary-dark text-white text-xs font-semibold px-6 py-2.5 rounded-lg"
        >
            Save Bulk Enquiry
        </button>
    </div>
</div>