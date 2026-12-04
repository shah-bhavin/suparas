<nav class="text-sm text-stone-500 mb-6">
    <a href="{{ url('/') }}" class="hover:text-gray-900">Home</a>
    <span class="mx-1.5">/</span>
    @if($product->category)
    <a href="{{ url('/categories/' . $product->category->slug) }}" class="hover:text-gray-900">{{
        $product->category->name }}</a>
    <span class="mx-1.5">/</span>
    @endif
    <span class="text-gray-900 font-medium">{{ $product->name }}</span>
</nav>