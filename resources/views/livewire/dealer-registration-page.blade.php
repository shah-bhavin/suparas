<div class="mx-auto max-w-[900px] px-4 py-8">
    <div class="rounded-2xl bg-white border border-stone-200 p-6 md:p-8 space-y-6">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">B2B / Dealer Registration</h1>
            <p class="text-sm text-stone-600 mt-1">
                Submit your firm and GSTIN details. Dealer pricing is publicly visible, while ordering at dealer prices requires Admin approval.
            </p>
        </div>

        @if($submitted || $approvalStatus)
            <div class="rounded-xl border p-4 text-xs {{ $approvalStatus === 'approved' ? 'bg-emerald-50 border-emerald-200 text-emerald-950' : 'bg-amber-50 border-amber-200 text-amber-950' }}">
                <p class="font-bold uppercase tracking-wider">Current Status: {{ strtoupper((string) $approvalStatus) }}</p>
                @if($approvalStatus === 'approved')
                    <p class="mt-1">Your dealer account is approved. Dealer pricing applies when logged in.</p>
                @else
                    <p class="mt-1">Your application is pending Admin review. Until approved, orders use retail pricing rules.</p>
                @endif
            </div>
        @endif

        <form wire:submit="register" class="space-y-4 text-xs">
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Contact Person Name *</label>
                    <input type="text" wire:model="name" class="w-full rounded-lg border border-stone-300 px-3 py-2">
                    @error('name') <span class="text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block font-semibold mb-1">Phone / WhatsApp *</label>
                    <input type="text" wire:model="phone" class="w-full rounded-lg border border-stone-300 px-3 py-2">
                    @error('phone') <span class="text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block font-semibold mb-1">Email Address *</label>
                    <input type="email" wire:model="email" class="w-full rounded-lg border border-stone-300 px-3 py-2">
                    @error('email') <span class="text-red-600">{{ $message }}</span> @enderror
                </div>
                @unless(auth()->check())
                    <div>
                        <label class="block font-semibold mb-1">Account Password *</label>
                        <input type="password" wire:model="password" class="w-full rounded-lg border border-stone-300 px-3 py-2">
                        @error('password') <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>
                @endunless
            </div>

            <div class="pt-2 border-t border-stone-100 grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Firm / Business Name *</label>
                    <input type="text" wire:model="firm_name" class="w-full rounded-lg border border-stone-300 px-3 py-2">
                    @error('firm_name') <span class="text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block font-semibold mb-1">Business Type *</label>
                    <select wire:model="business_type" class="w-full rounded-lg border border-stone-300 px-3 py-2 bg-white">
                        <option value="dealer">Dealer</option>
                        <option value="retailer">Retailer</option>
                        <option value="contractor">Contractor</option>
                        <option value="distributor">Distributor</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-1">GSTIN</label>
                    <input type="text" wire:model="gstin" placeholder="24AAAAA0000A1Z5" class="w-full rounded-lg border border-stone-300 px-3 py-2 uppercase">
                    @error('gstin') <span class="text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block font-semibold mb-1">PAN</label>
                    <input type="text" wire:model="pan" placeholder="AAAAA0000A" class="w-full rounded-lg border border-stone-300 px-3 py-2 uppercase">
                    @error('pan') <span class="text-red-600">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div class="sm:col-span-3">
                    <label class="block font-semibold mb-1">Billing / Shop Address *</label>
                    <input type="text" wire:model="billing_address" class="w-full rounded-lg border border-stone-300 px-3 py-2">
                    @error('billing_address') <span class="text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block font-semibold mb-1">City *</label>
                    <input type="text" wire:model="city" class="w-full rounded-lg border border-stone-300 px-3 py-2">
                    @error('city') <span class="text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block font-semibold mb-1">State *</label>
                    <input type="text" wire:model="state" class="w-full rounded-lg border border-stone-300 px-3 py-2">
                    @error('state') <span class="text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block font-semibold mb-1">Pincode *</label>
                    <input type="text" wire:model="pincode" maxlength="6" class="w-full rounded-lg border border-stone-300 px-3 py-2">
                    @error('pincode') <span class="text-red-600">{{ $message }}</span> @enderror
                </div>
            </div>

            <button
                type="submit"
                class="bg-primary hover:bg-primary-dark text-white font-semibold px-6 py-3 rounded-lg"
            >
                Submit Dealer Application
            </button>
        </form>
    </div>
</div>