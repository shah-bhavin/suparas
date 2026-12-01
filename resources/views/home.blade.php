@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="max-w-[1400px] mx-auto">
        <div class="grid lg:grid-cols-2">
            <div class="px-6 py-12 lg:py-16 flex flex-col justify-center">
                <p class="text-xs tracking-widest text-gray-500 mb-4">SUPARAS • B2C RETAIL &amp; APPROVED B2B DEALERS</p>
                <h1 class="text-4xl lg:text-5xl font-extrabold tracking-tight mb-4 leading-tight">
                    Every fitting &amp;<br>
                    hardware item<br>
                    <span class="text-primary">ready for your<br>project &amp; stock.</span>
                </h1>
                <p class="text-gray-600 mb-8 max-w-md text-sm sm:text-base">
                    1,000+ hardware products and 5,000+ variants with transparent retail and dealer pricing, quantity tiers, and local delivery rules.
                </p>
                <div class="grid grid-cols-3 gap-4 border-t border-gray-200 pt-6">
                    <div>
                        <div class="text-xl sm:text-2xl font-bold">5,000+</div>
                        <div class="text-xs text-gray-500">active SKUs &amp; variants</div>
                    </div>
                    <div>
                        <div class="text-xl sm:text-2xl font-bold">Qty Tiers</div>
                        <div class="text-xs text-gray-500">volume &amp; MOQ support</div>
                    </div>
                    <div>
                        <div class="text-xl sm:text-2xl font-bold">B2B + B2C</div>
                        <div class="text-xs text-gray-500">approved dealer rates</div>
                    </div>
                </div>
            </div>

            <div class="relative bg-gradient-to-br from-gray-100 to-gray-200 min-h-[300px] lg:min-h-[460px] flex items-center justify-center p-6">
                <div class="space-y-3 w-full max-w-sm">
                    <div class="bg-white/95 rounded-lg px-4 py-3 flex items-center gap-3 shadow-sm border">
                        <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-700 font-bold text-xs">✓</div>
                        <div class="text-sm font-medium">Retail &amp; Dealer prices shown transparently</div>
                    </div>
                    <div class="bg-white/95 rounded-lg px-4 py-3 flex items-center gap-3 shadow-sm border">
                        <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center text-amber-800 font-bold text-xs">%</div>
                        <div class="text-sm font-medium">Bulk ordering, CSV upload &amp; enquiry support</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Marquee Strip -->
    <div class="bg-white border-y border-gray-200 py-3 overflow-hidden">
        <div class="marquee-track text-sm text-gray-600">
            <span class="mx-4">Drawer Systems ✱ Telescopic &amp; Soft Close Slides ✱ Hinges &amp; Lifters ✱ Locks ✱ Kitchen &amp; Wardrobe ✱ Sliding Solutions ✱</span>
            <span class="mx-4">Drawer Systems ✱ Telescopic &amp; Soft Close Slides ✱ Hinges &amp; Lifters ✱ Locks ✱ Kitchen &amp; Wardrobe ✱ Sliding Solutions ✱</span>
        </div>
    </div>

    <!-- Shop by Department -->
    <section class="max-w-[1400px] mx-auto px-4 py-12">
        <p class="text-xs tracking-widest text-gray-500 mb-2">SHOP BY DEPARTMENT</p>
        <h2 class="text-2xl sm:text-3xl font-bold mb-6">Hardware &amp; fittings directory</h2>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach([
                ['Drawer Systems', 'Tandem & modular boxes', 'drawer-systems'],
                ['Drawer Slides', 'Telescopic & soft close', 'telescopic-slides'],
                ['Hinges & Lifters', 'Concealed & lift systems', 'hinges-lifters'],
                ['Locks', 'Furniture & cabinet locks', 'locks'],
                ['Kitchen Accessories', 'Pull-outs & organizers', 'kitchen-accessories'],
                ['Wardrobe Fittings', 'Channels & hangers', 'wardrobe-fittings'],
                ['Sliding Solutions', 'Smooth sliding hardware', 'sliding-solutions'],
                ['Bulk & Project', 'Volume & quote orders', 'bulk-order'],
            ] as [$title, $sub, $slug])
                <a href="{{ url('/categories/' . $slug) }}" class="group bg-white rounded-lg border p-4 hover:shadow-md transition">
                    <div class="aspect-[4/3] bg-cream rounded mb-3 flex items-center justify-center text-xs font-semibold text-gray-500">
                        {{ $title }}
                    </div>
                    <h3 class="font-semibold text-sm sm:text-base group-hover:text-primary transition">{{ $title }}</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ $sub }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Featured / Deals with Retail & Dealer Pricing -->
    <section class="max-w-[1400px] mx-auto px-4 py-8">
        <p class="text-xs tracking-widest text-gray-500 mb-2">CATALOGUE HIGHLIGHTS</p>
        <h2 class="text-2xl sm:text-3xl font-bold mb-6">Retail &amp; Dealer Pricing</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($featuredVariants ?? [] as $variant)
                <div class="bg-white rounded-lg border overflow-hidden flex flex-col justify-between">
                    <div>
                        <a href="{{ url('/products/' . $variant->product->slug) }}" class="block aspect-square bg-gray-50 flex items-center justify-center p-4 text-xs text-gray-400">
                            {{ $variant->sku }}
                        </a>
                        <div class="p-3.5">
                            <p class="text-xs text-gray-500">{{ $variant->product->category?->name ?? 'Hardware' }}</p>
                            <a href="{{ url('/products/' . $variant->product->slug) }}" class="font-semibold text-sm hover:text-primary line-clamp-2">
                                {{ $variant->product->name }} @if($variant->variant_name) — {{ $variant->variant_name }} @endif
                            </a>
                            <div class="mt-2.5 space-y-1 text-xs">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Retail Price:</span>
                                    <span class="font-bold text-sm text-gray-900">₹{{ number_format($variant->retail_price, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-amber-800">Dealer Price:</span>
                                    <span class="font-bold text-sm text-amber-800">₹{{ number_format($variant->dealer_price, 2) }}</span>
                                </div>
                                <p class="text-[11px] text-gray-500 pt-1">
                                    Dealer price ordering requires an approved dealer account.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="p-3.5 pt-0">
                        <a href="{{ url('/products/' . $variant->product->slug) }}" class="block w-full bg-primary hover:bg-primary-dark text-white text-center text-sm font-semibold py-2 rounded">
                            View Variants
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- How It Works -->
    <section class="max-w-[1400px] mx-auto px-4 py-12">
        <p class="text-xs tracking-widest text-gray-500 mb-2">HOW SUPARAS WORKS</p>
        <h2 class="text-2xl sm:text-3xl font-bold mb-6">Browse. Verify. Order.</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg border p-6">
                <div class="text-3xl font-bold text-primary mb-3">01</div>
                <h3 class="font-semibold mb-2">Pick exact variant &amp; SKU</h3>
                <p class="text-sm text-gray-600">Select size, finish, and quantity. Check retail and dealer pricing clearly.</p>
            </div>
            <div class="bg-white rounded-lg border p-6">
                <div class="text-3xl font-bold text-primary mb-3">02</div>
                <h3 class="font-semibold mb-2">Verify pincode &amp; MOQ</h3>
                <p class="text-sm text-gray-600">Serviceable area, stock availability, and minimum order quantities are checked.</p>
            </div>
            <div class="bg-white rounded-lg border p-6">
                <div class="text-3xl font-bold text-primary mb-3">03</div>
                <h3 class="font-semibold mb-2">Checkout or send enquiry</h3>
                <p class="text-sm text-gray-600">Place retail or approved-dealer orders, or submit bulk/WhatsApp enquiries.</p>
            </div>
        </div>
    </section>
@endsection