@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-[1200px] px-4 py-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">Account, Dealer Status &amp; Orders</h1>
            <p class="text-xs text-stone-500 mt-1">
                Signed in as <strong>{{ $user->name }}</strong> ({{ $user->email }})
            </p>
        </div>
        <a href="{{ route('dealer.register') }}" class="rounded-lg border border-stone-300 bg-white px-4 py-2 text-xs font-semibold text-gray-900 hover:bg-stone-50">
            Update Dealer Profile
        </a>
    </div>

    <!-- Dealer Business Status Card -->
    <div class="rounded-2xl bg-white border border-stone-200 p-6 text-xs">
        <h2 class="text-base font-bold text-gray-900 mb-3">B2B / Dealer Account Status</h2>

        @if($businessDetail)
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <span class="block text-stone-500">Firm Name</span>
                    <strong class="text-gray-900">{{ $businessDetail->firm_name }}</strong>
                </div>
                <div>
                    <span class="block text-stone-500">GSTIN</span>
                    <strong class="font-mono text-gray-900">{{ $businessDetail->gstin ?: 'Not Provided' }}</strong>
                </div>
                <div>
                    <span class="block text-stone-500">Approval Status</span>
                    <span class="inline-block mt-0.5 rounded-full px-2.5 py-0.5 font-bold uppercase {{ $businessDetail->approval_status === 'approved' ? 'bg-emerald-100 text-emerald-900' : 'bg-amber-100 text-amber-900' }}">
                        {{ $businessDetail->approval_status }}
                    </span>
                </div>
                <div>
                    <span class="block text-stone-500">Dealer Pricing Eligibility</span>
                    <strong class="text-gray-900">
                        {{ $businessDetail->approval_status === 'approved' ? 'Active on Approved Orders' : 'Pending Approval (Retail Rules Apply)' }}
                    </strong>
                </div>
            </div>

            @if($businessDetail->admin_remarks)
                <p class="mt-3 rounded-lg bg-stone-50 border border-stone-200 px-3 py-2 text-stone-700">
                    <strong>Admin Remarks:</strong> {{ $businessDetail->admin_remarks }}
                </p>
            @endif
        @else
            <p class="text-stone-600">
                No B2B dealer profile linked yet. <a href="{{ route('dealer.register') }}" class="text-primary font-semibold underline">Register as a Dealer / Business Buyer</a>.
            </p>
        @endif
    </div>

    <!-- Recent Orders Table -->
    <div class="rounded-2xl bg-white border border-stone-200 p-6 overflow-x-auto text-xs">
        <h2 class="text-base font-bold text-gray-900 mb-3">Recent Orders</h2>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-stone-200 text-stone-500 uppercase">
                    <th class="py-2.5 pr-3">Order #</th>
                    <th class="py-2.5 px-3">Pricing Mode</th>
                    <th class="py-2.5 px-3">Pincode</th>
                    <th class="py-2.5 px-3">Status</th>
                    <th class="py-2.5 px-3">Payment</th>
                    <th class="py-2.5 pl-3 text-right">Grand Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($orders as $order)
                    <tr>
                        <td class="py-3 pr-3 font-mono font-bold text-gray-900">{{ $order->order_number }}</td>
                        <td class="py-3 px-3 uppercase font-semibold">{{ $order->pricing_mode }}</td>
                        <td class="py-3 px-3 font-mono">{{ $order->delivery_pincode }}</td>
                        <td class="py-3 px-3 uppercase font-bold">{{ $order->status }}</td>
                        <td class="py-3 px-3 uppercase">{{ $order->payment_status }}</td>
                        <td class="py-3 pl-3 text-right font-extrabold text-gray-900">₹{{ number_format((float) $order->grand_total, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-stone-500">No orders placed yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection