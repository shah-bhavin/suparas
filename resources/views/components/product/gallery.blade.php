<div class="grid gap-8 rounded-2xl bg-white border border-stone-200 p-5 md:grid-cols-2 md:p-8">

    <!-- Left: Product Gallery & Variant Switcher -->

    @php
    $variantImages = $activeVariant?->image_path ?? [];

    // Handle JSON string or single image path
    if (is_string($variantImages)) {
    $decoded = json_decode($variantImages, true);

    $variantImages = is_array($decoded)
    ? $decoded
    : ($variantImages ? [$variantImages] : []);
    }

    if (!is_array($variantImages)) {
    $variantImages = [];
    }

    $variantImages = array_values(array_filter($variantImages));
    @endphp

    <div class="space-y-4">


        <div wire:key="variant-gallery-{{ $activeVariant?->id }}" x-data="{
        images: @js($variantImages),
        selected: 0,

        get currentImage() {
            return this.images[this.selected];
        },

        selectImage(index) {
            this.selected = index;
        },

        getPosition(offset) {
            const total = this.images.length;
            return (this.selected + offset + total) % total;
        }
        }" class="flex gap-3 items-center">

            <!-- Infinite Vertical Thumbnails -->
            <div class="w-20 shrink-0 flex flex-col items-center gap-2 overflow-hidden" x-show="images.length > 1">

                <template x-for="offset in [-2, -1, 0, 1, 2]" :key="offset">

                    <button type="button" @click="selectImage(getPosition(offset))"
                        class="w-16 h-16 rounded-lg border-2 p-1 bg-white shrink-0 transition-all duration-300" :class="offset === 0
                    ? 'border-primary scale-110 shadow-md'
                    : 'border-stone-200 opacity-60 hover:opacity-100'">

                        <img :src="'{{ asset('storage') }}/' + images[getPosition(offset)]"
                            class="w-full h-full object-contain">

                    </button>

                </template>

            </div>

            <!-- Main Selected Image -->
            <div
                class="flex-1 min-w-0 flex items-center justify-center rounded-xl bg-[#F8F5F0] border border-stone-200 p-6 min-h-[320px]">

                <template x-if="images.length > 0">

                    <img :src="'{{ asset('storage') }}/' + currentImage" alt="{{ $product->name }}"
                        class="max-h-[26rem] w-full object-contain transition-all duration-300">

                </template>

                <template x-if="images.length === 0">

                    <div class="text-center">
                        <p class="text-xl font-bold">
                            {{ $activeVariant?->sku ?? 'N/A' }}
                        </p>
                    </div>

                </template>

            </div>

        </div>



        <!-- Variant Switcher - Keep Existing -->
        @if($product->variants->count() > 1)

        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-stone-500 mb-2">
                Select Variant ({{ $product->variants->count() }})
            </p>

            <div class="flex flex-wrap gap-2">

                @foreach($product->variants as $variant)

                @php
                $selected = $activeVariant?->id === $variant->id;
                @endphp

                <button type="button" wire:click="selectVariant({{ $variant->id }})" class="px-3.5 py-2 rounded-lg text-xs font-semibold border transition
                        {{ $selected
                            ? 'border-primary bg-primary text-white'
                            : 'border-stone-300 bg-white text-gray-800 hover:border-gray-900'
                        }}">
                    {{ $variant->variant_name ?? $variant->sku }}
                </button>

                @endforeach

            </div>
        </div>

        @endif

    </div>