<div class="mx-auto max-w-[1400px] px-4 py-6">
    <!-- Breadcrumb -->
    <nav class="text-sm text-stone-500 mb-6">
        <a href="{{ url('/') }}" class="hover:text-gray-900">Home</a>
        <span class="mx-1.5">/</span>
        @if($product->category)
            <a href="{{ url('/categories/' . $product->category->slug) }}" class="hover:text-gray-900">{{ $product->category->name }}</a>
            <span class="mx-1.5">/</span>
        @endif
        <span class="text-gray-900 font-medium">{{ $product->name }}</span>
    </nav>

    <div class="grid gap-8 rounded-2xl bg-white border border-stone-200 p-5 md:grid-cols-2 md:p-8">
        <!-- Left: Gallery & Variant Switcher -->
        <div class="space-y-4">
            <div class="flex items-center justify-center rounded-xl bg-[#F8F5F0] border border-stone-200 p-6 min-h-[320px]">
                @if($activeVariant?->image_path)
                    <img src="{{ asset('storage/' . $activeVariant->image_path) }}" alt="{{ $product->name }}" class="max-h-[26rem] w-full object-contain">
                @else
                    <div class="text-center">
                        <p class="text-xs uppercase tracking-widest text-stone-400">Variant SKU</p>
                        <p class="text-xl font-extrabold text-gray-900 mt-1">{{ $activeVariant?->sku ?? 'N/A' }}</p>
                        <p class="text-xs text-stone-500 mt-1">{{ $activeVariant?->variant_name ?? $product->name }}</p>
                    </div>
                @endif
            </div>

            @if($product->variants->count() > 1)
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-stone-500 mb-2">Select Variant ({{ $product->variants->count() }})</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product->variants as $variant)
                            @php $selected = $activeVariant?->id === $variant->id; @endphp
                            <button
                                type="button"
                                wire:click="selectVariant({{ $variant->id }})"
                                class="px-3.5 py-2 rounded-lg text-xs font-semibold border transition {{ $selected ? 'border-primary bg-primary text-white' : 'border-stone-300 bg-white text-gray-800 hover:border-gray-900' }}"
                            >
                                {{ $variant->variant_name ?? $variant->sku }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Right: Pricing, MOQ, Stock, Pincode & Actions -->
        <div class="space-y-5">
            <div>
                <div class="flex flex-wrap items-center gap-2 text-xs text-stone-500">
                    @if($product->brand)
                        <span class="font-bold uppercase tracking-widest">{{ $product->brand->name }}</span>
                        <span>•</span>
                    @endif
                    @if($product->product_code)
                        <span>Code: <strong>{{ $product->product_code }}</strong></span>
                        <span>•</span>
                    @endif
                    <span>SKU: <strong class="font-mono text-gray-900">{{ $activeVariant?->sku ?? '-' }}</strong></span>
                </div>

                <h1 class="mt-1 text-2xl font-extrabold text-gray-900 sm:text-3xl">{{ $product->name }}</h1>
                @if($product->short_description)
                    <p class="mt-2 text-sm text-stone-600">{!! \Illuminate\Support\Str::sanitizeHtml($product->short_description) !!}</p>
                @endif
            </div>

            <!-- Retail & Dealer Pricing Box -->
            <div class="rounded-xl bg-[#F8F5F0] border border-stone-200 p-4 space-y-2">
                <div class="flex flex-wrap items-baseline gap-6">
                    <div>
                        <span class="block text-[11px] uppercase tracking-wider text-stone-500">Retail Price</span>
                        <span class="text-2xl font-extrabold text-gray-900">₹{{ number_format($breakdown['retail_unit_price'], 2) }}</span>
                        @if($activeVariant?->packing_unit)
                            <span class="text-xs text-stone-500">/ {{ $activeVariant->packing_unit }}</span>
                        @endif
                    </div>

                    <div>
                        <span class="block text-[11px] uppercase tracking-wider text-amber-900">Dealer Price</span>
                        <span class="text-xl font-extrabold text-amber-800">₹{{ number_format($breakdown['dealer_unit_price'], 2) }}</span>
                    </div>

                    @if($breakdown['mrp'] > $breakdown['retail_unit_price'])
                        <span class="text-sm text-stone-400 line-through">MRP ₹{{ number_format($breakdown['mrp'], 2) }}</span>
                    @endif
                </div>

                <p class="text-xs text-stone-600">
                    @if($breakdown['is_approved_dealer'])
                        Approved Dealer rate active for your account.
                    @else
                        Both Retail and Dealer prices are shown publicly. Dealer price checkout requires an approved dealer account.
                    @endif
                </p>

                <div class="pt-2 border-t border-stone-200 flex flex-wrap gap-4 text-xs">
                    <span>MOQ: <strong>{{ $breakdown['moq'] }}</strong></span>
                    <span>
                        Stock:
                        @if($availableStock > 0)
                            <strong class="text-emerald-700">In Stock ({{ $availableStock }})</strong>
                        @else
                            <strong class="text-red-700">Out of Stock / Enquiry</strong>
                        @endif
                    </span>
                    <span>Applied Unit Rate: <strong>₹{{ number_format($breakdown['applied_unit_price'], 2) }}</strong></span>
                </div>
            </div>

            <!-- Quantity Tiers Table if present -->
            @if($activeVariant && $activeVariant->quantityTiers->where('is_active', true)->count() > 0)
                <div class="rounded-xl border border-stone-200 p-3.5">
                    <p class="text-xs font-bold uppercase tracking-wider text-stone-500 mb-2">Quantity Price Tiers</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs">
                        @foreach($activeVariant->quantityTiers->where('is_active', true)->sortBy('min_qty') as $tier)
                            <div class="bg-stone-50 border border-stone-200 rounded-lg p-2">
                                <span class="block text-stone-500">
                                    {{ $tier->min_qty }}{{ $tier->max_qty ? '–' . $tier->max_qty : '+' }} ({{ strtoupper($tier->audience_type) }})
                                </span>
                                <strong class="text-gray-900">₹{{ number_format((float) $tier->unit_price, 2) }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Quantity & Primary Buttons -->
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center rounded-lg border border-stone-300 bg-white">
                    <button type="button" wire:click="stepQuantity(-1)" class="px-3 py-2 text-lg font-bold" aria-label="Decrease">−</button>
                    <input
                        type="number"
                        wire:model.live="quantity"
                        min="{{ $breakdown['moq'] }}"
                        class="w-16 border-x border-stone-300 py-2 text-center text-sm font-semibold"
                    >
                    <button type="button" wire:click="stepQuantity(1)" class="px-3 py-2 text-lg font-bold" aria-label="Increase">+</button>
                </div>

                <button
                    type="button"
                    wire:click="addToCart"
                    class="bg-primary hover:bg-primary-dark text-white font-semibold px-7 py-3 rounded-lg text-sm"
                >
                    Add to Cart
                </button>

                <button
                    type="button"
                    wire:click="$toggle('showEnquiryModal')"
                    class="border border-stone-300 hover:border-gray-900 bg-white text-gray-900 font-semibold px-4 py-3 rounded-lg text-sm"
                >
                    Enquiry / WhatsApp
                </button>
            </div>

            <p class="text-sm text-stone-700">
                Line total: <strong class="text-gray-900">₹{{ number_format($breakdown['line_subtotal'], 2) }}</strong>
            </p>

            @if($statusMessage)
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-2.5 text-xs font-medium text-emerald-900">
                    {{ $statusMessage }}
                </div>
            @endif

            <!-- Pincode Serviceability Check -->
            <div class="border-t border-stone-200 pt-4">
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Check Delivery Pincode</label>
                <div class="flex gap-2 max-w-sm">
                    <input
                        type="text"
                        wire:model="pincode"
                        maxlength="6"
                        placeholder="Enter 6-digit pincode"
                        class="flex-1 rounded-lg border border-stone-300 px-3 py-2 text-sm"
                    >
                    <button
                        type="button"
                        wire:click="checkPincode"
                        class="bg-[#1A1A1A] hover:bg-gray-800 text-white text-xs font-semibold px-4 py-2 rounded-lg"
                    >
                        Check
                    </button>
                </div>
                @error('pincode')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror

                @if($pincodeResult)
                    <div class="mt-2.5 rounded-lg border p-3 text-xs {{ $pincodeResult['serviceable'] ? 'bg-emerald-50 border-emerald-200 text-emerald-950' : 'bg-amber-50 border-amber-200 text-amber-950' }}">
                        @if($pincodeResult['serviceable'])
                            <p class="font-bold">Serviceable — {{ $pincodeResult['zone_name'] }} ({{ $pincodeResult['pincode'] }})</p>
                            <p class="mt-0.5">
                                Delivery charge: <strong>₹{{ number_format($pincodeResult['delivery_charge'], 2) }}</strong>
                                • Min order: <strong>₹{{ number_format($pincodeResult['min_order_amount'], 2) }}</strong>
                                @if($pincodeResult['estimated_delivery_text'])
                                    • {{ $pincodeResult['estimated_delivery_text'] }}
                                @endif
                            </p>
                        @else
                            <p class="font-bold">Pincode {{ $pincodeResult['pincode'] }} is not currently in an active local delivery zone.</p>
                        @endif
                    </div>
                @endif
            </div>

            <!-- DB-First Enquiry + WhatsApp Panel -->
            @if($showEnquiryModal)
                <div class="rounded-xl border border-stone-300 bg-stone-50 p-4 space-y-3">
                    <h2 class="text-sm font-bold text-gray-900">Product Enquiry / WhatsApp Notification</h2>
                    <p class="text-[11px] text-stone-600">Enquiry is saved in the database first before generating WhatsApp communication.</p>
                    <div class="grid sm:grid-cols-2 gap-3 text-xs">
                        <div>
                            <label class="block font-medium mb-1">Name *</label>
                            <input type="text" wire:model="enquiryName" class="w-full rounded border border-stone-300 px-2.5 py-1.5 bg-white">
                            @error('enquiryName') <span class="text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-medium mb-1">Phone / WhatsApp *</label>
                            <input type="text" wire:model="enquiryPhone" class="w-full rounded border border-stone-300 px-2.5 py-1.5 bg-white">
                            @error('enquiryPhone') <span class="text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block font-medium mb-1">Notes</label>
                            <input type="text" wire:model="enquiryNotes" placeholder="Quantity / project / finish requirements" class="w-full rounded border border-stone-300 px-2.5 py-1.5 bg-white">
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" wire:click="submitEnquiry(false)" class="bg-[#1A1A1A] text-white text-xs font-semibold px-4 py-2 rounded-lg">
                            Save Enquiry
                        </button>
                        <button type="button" wire:click="submitEnquiry(true)" class="bg-emerald-700 text-white text-xs font-semibold px-4 py-2 rounded-lg">
                            Save &amp; Prepare WhatsApp
                        </button>
                    </div>
                    @if($whatsappUrl)
                        <div class="pt-1">
                            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="inline-block text-xs font-bold text-emerald-800 underline">
                                Open WhatsApp Message ({{ $createdEnquiryNumber }}) →
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Full Description & Specifications -->
    <div class="mt-8 grid gap-6 md:grid-cols-2">
        <div class="rounded-2xl bg-white border border-stone-200 p-6">
            <h2 class="text-lg font-bold mb-3">Description</h2>
            {{-- <p class="text-sm text-stone-600 leading-relaxed">
                {{ $product->full_description ?: ($product->short_description ?: 'Detailed specifications available in catalogue.') }}
            </p>             --}}
            {!! \Illuminate\Support\Str::sanitizeHtml(
        $product->full_description
            ?: ($product->short_description ?: 'Detailed specifications available in catalogue.')
    ) !!}
        </div>

        <div class="rounded-2xl bg-white border border-stone-200 p-6">
            <h2 class="text-lg font-bold mb-3">Technical Specifications</h2>
            @if(!empty($product->specifications) && is_array($product->specifications))
                <dl class="divide-y divide-stone-100 text-xs">
                    @foreach($product->specifications as $key => $val)
                        <div class="py-2 flex justify-between gap-4">
                            <dt class="text-stone-500 font-medium">{{ $key }}</dt>
                            <dd class="text-gray-900 font-semibold text-right">{{ is_array($val) ? implode(', ', $val) : $val }}</dd>
                        </div>
                    @endforeach
                </dl>
            @else
                <p class="text-xs text-stone-500">Specifications to be populated from SUPARAS 2026–27 catalogue data.</p>
            @endif
        </div>
    </div>
</div>