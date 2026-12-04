<div class="mx-auto max-w-[1400px] px-4 py-6">
    <!-- Breadcrumb -->
    @include('components.product.breadcrumb')

    @include('components.product.gallery')

    @include('components.product.variants')

    <!-- Right: Pricing, MOQ, Stock, Pincode & Actions -->
    
</div>

<!-- Full Description & Specifications -->
<div class="mt-8 grid gap-6 md:grid-cols-2">
    <div class="rounded-2xl bg-white border border-stone-200 p-6">
        <h2 class="text-lg font-bold mb-3">Description</h2>
        <p class="text-sm text-stone-600 leading-relaxed">
            {{ $product->full_description ?: ($product->short_description ?: 'Detailed specifications available in
            catalogue.') }}
        </p>
    </div>

    <div class="rounded-2xl bg-white border border-stone-200 p-6">
        <h2 class="text-lg font-bold mb-3">Technical Specifications</h2>
        @if(!empty($product->specifications) && is_array($product->specifications))
        <dl class="divide-y divide-stone-100 text-xs">
            @foreach($product->specifications as $key => $val)
            <div class="py-2 flex justify-between gap-4">
                <dt class="text-stone-500 font-medium">{{ $key }}</dt>
                <dd class="text-gray-900 font-semibold text-right">{{ is_array($val) ? implode(', ', $val) : $val }}
                </dd>
            </div>
            @endforeach
        </dl>
        @else
        <p class="text-xs text-stone-500">Specifications to be populated from SUPARAS 2026–27 catalogue data.</p>
        @endif
    </div>
</div>
</div>