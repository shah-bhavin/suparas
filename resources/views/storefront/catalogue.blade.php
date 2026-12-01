@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-[1400px] px-4 py-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">
                {{ $activeCategory ? $activeCategory->name : (request('q') ? 'Search: "' . request('q') . '"' : 'All Products & Variants') }}
            </h1>
            <p class="text-xs text-stone-500 mt-1">
                Showing {{ $variants->total() }} sellable variant(s) • Both Retail and Dealer prices displayed publicly.
            </p>
        </div>

        <form action="{{ route('search') }}" method="GET" class="flex gap-2 w-full md:w-auto">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Search SKU, product, size, finish..."
                class="w-full md:w-72 rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm"
            >
            <button type="submit" class="bg-[#1A1A1A] hover:bg-gray-800 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                Search
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left Sidebar: Categories -->
        <aside class="lg:col-span-3 space-y-4">
            <div class="rounded-xl bg-white border border-stone-200 p-4">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-stone-500 mb-3">Categories</h2>
                <ul class="space-y-1.5 text-sm">
                    <li>
                        <a href="{{ route('products.index') }}"
                           class="block rounded-lg px-3 py-2 font-medium {{ !$activeCategorySlug ? 'bg-primary text-white' : 'text-gray-700 hover:bg-stone-100' }}">
                            All Categories
                        </a>
                    </li>
                    @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('categories.show', $cat->slug) }}"
                               class="block rounded-lg px-3 py-2 font-medium {{ $activeCategorySlug === $cat->slug ? 'bg-primary text-white' : 'text-gray-700 hover:bg-stone-100' }}">
                                {{ $cat->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>

        <!-- Right Grid: Product Variant Cards -->
        <div class="lg:col-span-9">
            @if($variants->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach($variants as $variant)
                        @php $product = $variant->product; @endphp
                        <div class="rounded-2xl bg-white border border-stone-200 p-4 flex flex-col justify-between hover:border-stone-400 transition">
                            <div>
                                <div class="flex items-center justify-between text-[11px] text-stone-500 mb-2">
                                    <span class="font-mono font-semibold text-gray-800">{{ $variant->sku }}</span>
                                    <span>MOQ: <strong>{{ $variant->moq }}</strong></span>
                                </div>

                                <div class="rounded-xl bg-[#F8F5F0] border border-stone-200 h-36 flex items-center justify-center p-3 mb-3">
                                    @if($variant->image_path)
                                        <img src="{{ asset('storage/' . $variant->image_path) }}" alt="{{ $product->name }}" class="max-h-full object-contain">
                                    @else
                                        <span class="text-xs font-bold text-stone-500 text-center">{{ $variant->variant_name ?? $variant->sku }}</span>
                                    @endif
                                </div>

                                <h3 class="text-sm font-bold text-gray-900 line-clamp-2">{{ $product->name }}</h3>
                                @if($variant->variant_name)
                                    <p class="text-xs text-stone-500 mt-0.5">{{ $variant->variant_name }}</p>
                                @endif
                            </div>

                            <div class="mt-4 pt-3 border-t border-stone-100">
                                <div class="flex items-baseline justify-between gap-2">
                                    <div>
                                        <span class="block text-[10px] uppercase text-stone-400">Retail</span>
                                        <strong class="text-base font-extrabold text-gray-900">₹{{ number_format((float) $variant->retail_price, 2) }}</strong>
                                    </div>
                                    <div class="text-right">
                                        <span class="block text-[10px] uppercase text-amber-800">Dealer</span>
                                        <strong class="text-sm font-extrabold text-amber-800">₹{{ number_format((float) $variant->dealer_price, 2) }}</strong>
                                    </div>
                                </div>

                                <a href="{{ route('products.show', $product->slug) }}"
                                   class="mt-3 block w-full text-center rounded-lg bg-[#1A1A1A] hover:bg-gray-800 text-white text-xs font-semibold py-2.5">
                                    View &amp; Select Variant
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $variants->links() }}
                </div>
            @else
                <div class="rounded-2xl bg-white border border-stone-200 p-10 text-center">
                    <p class="text-base font-bold text-gray-800">No matching variants found.</p>
                    <p class="text-xs text-stone-500 mt-1">Try searching by another SKU, product code, category, or clear filters.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection