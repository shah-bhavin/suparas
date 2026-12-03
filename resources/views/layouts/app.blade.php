<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SUPARAS — Hardware & Building Materials' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#E11D2E', dark: '#C41A28' },
                        cream: '#F8F5F0'
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        @keyframes marqueeScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .marquee-track {
            display: flex;
            width: max-content;
            animation: marqueeScroll 28s linear infinite;
        }
    </style>
    @livewireStyles
</head>
<body class="bg-[#F8F5F0] text-gray-900 antialiased">

    <!-- Top Bar -->
    <div class="bg-[#1A1A1A] text-white text-xs tracking-wider py-2 px-4">
        <div class="max-w-[1400px] mx-auto flex justify-between items-center gap-4">
            <div class="hidden sm:block">SUPARAS • RETAIL (B2C) &amp; APPROVED DEALER (B2B) • INR (₹)</div>
            <div class="flex items-center gap-6 text-xs ml-auto sm:ml-0">
                <a href="{{ route('bulk-order') }}" class="hover:underline">BULK &amp; TRADE PRICING</a>
                <a href="{{ route('enquiry.page') }}" class="hover:underline">ENQUIRY / WHATSAPP</a>
                <a href="{{ route('dealer.register') }}" class="hover:underline">DEALER PORTAL →</a>
            </div>
        </div>
    </div>

    <!-- Sticky Header -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-40">
        <div class="max-w-[1400px] mx-auto px-4 py-3 flex items-center gap-4">
            <a href="{{ route('home') }}" class="flex-shrink-0">
                <span class="text-2xl font-bold tracking-tight text-gray-900">Su<span class="text-primary">paras</span></span>
            </a>

            <!-- Delivery Pincode Indicator -->
            <a href="{{ route('checkout') }}" class="hidden md:flex items-center gap-2 text-sm text-gray-600 border-l pl-4 hover:text-gray-900">
                <svg class="w-4 h-4 text-primary shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                </svg>
                <span class="leading-tight">Deliver to<br><strong class="text-gray-900">Check Pincode</strong></span>
            </a>

            <!-- Search Bar -->
            <div class="flex-1 max-w-2xl mx-2">
                <form action="{{ route('search') }}" method="GET" class="relative">
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Search product name, SKU, code, size, material, finish..."
                        class="w-full border border-gray-300 rounded-md py-2.5 pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary"
                    >
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </form>
            </div>

            <!-- Cart Trigger (Livewire) -->
            <livewire:cart-drawer />
        </div>

        <!-- Category Navigation -->
        <nav class="hidden md:block border-t border-gray-100 bg-white">
            <div class="max-w-[1400px] mx-auto px-4 flex items-center gap-6 py-2.5 text-sm overflow-x-auto">
                <a href="{{ route('categories.show', 'drawer-systems') }}" class="hover:text-primary whitespace-nowrap">Drawer Systems</a>
                <a href="{{ route('categories.show', 'telescopic-slides') }}" class="hover:text-primary whitespace-nowrap">Drawer Slides</a>
                <a href="{{ route('categories.show', 'hinges-lifters') }}" class="hover:text-primary whitespace-nowrap">Hinges &amp; Lifters</a>
                <a href="{{ route('categories.show', 'locks') }}" class="hover:text-primary whitespace-nowrap">Locks</a>
                <a href="{{ route('categories.show', 'kitchen-wardrobe') }}" class="hover:text-primary whitespace-nowrap">Kitchen &amp; Wardrobe</a>
                <a href="{{ route('categories.show', 'sliding-solutions') }}" class="hover:text-primary whitespace-nowrap">Sliding Solutions</a>
                <a href="{{ route('products.index') }}" class="hover:text-primary whitespace-nowrap">All Products</a>
                <a href="{{ route('bulk-order') }}" class="ml-auto text-primary font-medium whitespace-nowrap">Deals &amp; Bulk Tiers</a>
            </div>
        </nav>
    </header>

    <!-- Page Content -->
    <main>
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#1A1A1A] text-gray-300 mt-14">
        <div class="max-w-[1400px] mx-auto px-4 py-12 grid md:grid-cols-4 gap-8">
            <div>
                <div class="text-white text-xl font-bold mb-3">Su<span class="text-primary">paras</span></div>
                <p class="text-sm text-gray-400">Hardware &amp; fittings platform for B2C retail buyers and approved B2B dealers. Local delivery rules apply.</p>
            </div>
            <div>
                <h4 class="text-white font-medium mb-3">Shop</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('products.index') }}" class="hover:text-white">All Products</a></li>
                    <li><a href="{{ route('bulk-order') }}" class="hover:text-white">Bulk Order &amp; Upload</a></li>
                    <li><a href="{{ route('enquiry.page') }}" class="hover:text-white">Product &amp; Bulk Enquiry</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-medium mb-3">Account &amp; Dealer</h4>
                <ul class="space-y-2 text-sm">
                    @auth
                        <li><a href="{{ route('account.status') }}" class="hover:text-white">Account &amp; Order Status</a></li>
                    @else
                        <li><a href="{{ url('/login') }}" class="hover:text-white">Customer Login</a></li>
                    @endauth
                    <li><a href="{{ route('dealer.register') }}" class="hover:text-white">Dealer Registration</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-medium mb-3">Policies &amp; Support</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li>Privacy • Terms • Shipping</li>
                    <li>Returns • Cancellation • Warranty</li>
                    <li>Built with Antrix Web Solution</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 text-center text-xs py-4 text-gray-400">
            © {{ date('Y') }} SUPARAS. All rights reserved.
        </div>
    </footer>

    @livewireScripts
</body>
</html>