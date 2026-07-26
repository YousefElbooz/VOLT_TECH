@extends('layouts.app')

@section('title', 'Orders Management - VOLT_TECH Admin')

@section('content')
<div class="flex flex-1 overflow-hidden min-h-[calc(100vh-80px)]">
    <!-- Sidebar Navigation -->
    @include('partials.staff_sidebar')

    <!-- Main Panel -->
    <main class="flex-1 overflow-y-auto p-grid-margin bg-background">
        <header class="mb-8 border-b-border-width border-on-background pb-4 flex justify-between items-end">
            <div>
                <h1 class="font-display-lg text-display-lg text-on-background uppercase tracking-tight">Orders Management</h1>
                <p class="text-xs uppercase text-on-surface-variant font-bold tracking-widest mt-1">ADMINISTRATIVE ORDER CONTROL & REFUND DEDUCTIONS</p>
            </div>
            <div class="font-label-bold text-label-bold bg-primary-fixed text-on-background px-4 py-2 border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000]">
                TOTAL ORDERS: {{ $orders->total() }}
            </div>
        </header>

        @if(session('success'))
            <div class="bg-secondary-fixed text-on-background p-4 font-button uppercase border-border-width border-on-background mb-6 brutal-shadow">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b-border-width border-on-background bg-surface-variant">
                        <th class="p-4 font-label-bold uppercase">Tracking Ref</th>
                        <th class="p-4 font-label-bold uppercase">Customer</th>
                        <th class="p-4 font-label-bold uppercase">Items Purchased</th>
                        <th class="p-4 font-label-bold uppercase">Total / Refund</th>
                        <th class="p-4 font-label-bold uppercase">Order Date</th>
                        <th class="p-4 font-label-bold uppercase text-right">Status / Action</th>
                    </tr>
                </thead>
                <tbody class="font-body-md">
                    @if(count($orders) > 0)
                        @foreach($orders as $order)
                            <tr class="border-b-border-width border-on-background hover:bg-surface-container-low transition-colors">
                                <td class="p-4 font-bold">#{{ $order->tracking_reference }}</td>
                                <td class="p-4">
                                    <span class="block font-bold uppercase">{{ $order->customer_email }}</span>
                                    <span class="text-xs text-on-surface-variant uppercase font-normal">{{ $order->customer_phone }}</span>
                                </td>
                                <td class="p-4 text-xs font-bold uppercase">
                                    @foreach($order->orderItems as $item)
                                        <div>• {{ $item->product?->name ?? 'Hardware' }} (x{{ $item->quantity }})</div>
                                    @endforeach
                                </td>
                                <td class="p-4 font-bold">
                                    <span>${{ number_format($order->total_amount, 2) }}</span>
                                    @if($order->refunded_amount > 0)
                                        <span class="block text-[10px] text-error font-bold uppercase mt-1">REFUNDED: -${{ number_format($order->refunded_amount, 2) }}</span>
                                    @endif
                                </td>
                                <td class="p-4 text-xs font-mono uppercase">{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                <td class="p-4 text-right">
                                    <div class="mb-2">
                                        <span class="inline-block px-2 py-1 bg-tertiary-fixed text-on-tertiary-fixed text-[10px] font-bold tracking-widest uppercase border border-on-background">
                                            {{ $order->status }}
                                        </span>
                                    </div>
                                    @if(!in_array($order->status, ['CANCELLED', 'DELIVERED', 'REFUNDED']))
                                        <form action="{{ route('admin.orders.initiate-cancel', $order->id) }}" method="POST" class="inline-flex flex-col items-end gap-2">
                                            @csrf
                                            <input type="number" step="0.01" min="0" name="proposed_refund" value="{{ $order->total_amount }}" class="w-24 bg-surface-container-lowest border-2 border-black p-1 text-xs font-bold focus:outline-none" title="Proposed Refund Amount" required />
                                            <input type="text" name="reason" placeholder="Reason for cancellation..." class="w-48 bg-surface-container-lowest border-2 border-black p-1 text-xs font-bold focus:outline-none" required />
                                            <button type="submit" class="bg-error text-on-error border-2 border-black px-3 py-1 font-button text-[10px] uppercase hover:translate-x-0.5 hover:translate-y-0.5 shadow-[2px_2px_0px_0px_#000000] transition-all font-bold">
                                                Initiate Cancel
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="p-8 text-center uppercase font-headline-md">No orders recorded yet.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </main>
</div>
@endsection
