@extends('layouts.app')

@section('title', 'VOLT_TECH Admin Dashboard')

@push('styles')
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 1, 'wght' 700;
    }
</style>
@endpush

@section('content')
<div class="flex flex-1 overflow-hidden min-h-[calc(100vh-80px)]">
    <!-- Sidebar Navigation -->
    @include('partials.staff_sidebar')

    <!-- Main Panel -->
    <main class="flex-1 overflow-y-auto p-grid-margin bg-background">
        <header class="mb-8 border-b-border-width border-on-background pb-4 flex justify-between items-end">
            <div>
                <h1 class="font-display-lg text-display-lg text-on-background uppercase tracking-tight">System Status</h1>
                <p class="text-xs uppercase text-on-surface-variant font-bold tracking-widest mt-1">LOGGED IN AS: {{ auth()->user()->email }} (ADMIN USER)</p>
            </div>
            <div class="font-label-bold text-label-bold bg-tertiary text-on-tertiary px-4 py-2 border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000]">
                LIVE SYSTEM DATA
            </div>
        </header>

        <!-- Grid Layout -->
        <div class="grid grid-cols-12 gap-gutter">
            <!-- Metric Card 1: Total Revenue -->
            <div class="col-span-12 md:col-span-4 bg-primary-fixed border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] p-6 flex flex-col justify-between h-48 hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] transition-all cursor-pointer">
                <div class="flex justify-between items-start">
                    <span class="font-label-bold text-label-bold uppercase text-on-background">Total Revenue</span>
                    <span class="material-symbols-outlined text-3xl">payments</span>
                </div>
                <div class="font-headline-lg text-headline-lg text-on-background">
                    ${{ number_format($totalRevenue, 2) }}
                </div>
            </div>

            <!-- Metric Card 2: Active Orders -->
            <div class="col-span-12 md:col-span-4 bg-secondary-fixed border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] p-6 flex flex-col justify-between h-48 hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] transition-all cursor-pointer">
                <div class="flex justify-between items-start">
                    <span class="font-label-bold text-label-bold uppercase text-on-background">Active Orders</span>
                    <span class="material-symbols-outlined text-3xl">local_shipping</span>
                </div>
                <div class="font-headline-lg text-headline-lg text-on-background">
                    {{ number_format($activeOrdersCount) }} ACTIVE
                </div>
            </div>

            <!-- Metric Card 3: Low Stock Items -->
            <a href="{{ route('staff.stock.dashboard') }}" class="col-span-12 md:col-span-4 bg-tertiary border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] p-6 flex flex-col justify-between h-48 hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] transition-all cursor-pointer text-on-tertiary block">
                <div class="flex justify-between items-start">
                    <span class="font-label-bold text-label-bold uppercase">Low Stock Items</span>
                    <span class="material-symbols-outlined text-3xl">warning</span>
                </div>
                <div class="font-headline-lg text-headline-lg">
                    {{ $lowStockCount }} CRITICAL
                </div>
            </a>

            <!-- Blocky Chart Section: 7-Day Sales Volume -->
            <div class="col-span-12 lg:col-span-12 bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] p-6 mt-8">
                <div class="flex justify-between items-center mb-6 border-b-border-width border-on-background pb-2">
                    <h3 class="font-headline-md text-headline-md uppercase text-on-background">Sales Volume (Last 7 Days)</h3>
                    <span class="text-xs uppercase font-bold bg-primary-container px-3 py-1 border-2 border-black">TODAY IS HIGHLIGHTED IN PINK</span>
                </div>

                <div class="h-64 flex items-end gap-4 border-l-border-width border-b-border-width border-on-background p-4 relative pt-8">
                    <!-- Y Axis Max Label -->
                    <div class="absolute left-2 top-2 font-label-bold text-xs text-on-surface-variant uppercase">
                        Max: ${{ number_format($maxSales, 2) }}
                    </div>

                    @foreach($salesLast7Days as $day)
                        @php
                            $heightPct = $maxSales > 0 ? max(12, min(100, round(($day['total'] / $maxSales) * 100))) : 12;
                        @endphp
                        <div class="flex-1 flex flex-col items-center justify-end h-full group relative">
                            <!-- Tooltip on hover -->
                            <div class="opacity-0 group-hover:opacity-100 transition-opacity absolute -top-10 bg-black text-white text-xs p-1 font-mono uppercase z-20 pointer-events-none whitespace-nowrap">
                                {{ $day['date'] }}: ${{ number_format($day['total'], 2) }}
                            </div>
                            <!-- Bar Element: Current Day is PINK (bg-tertiary) -->
                            <div class="w-full border-border-width border-on-background transition-all duration-300 {{ $day['is_today'] ? 'bg-tertiary hover:bg-tertiary-fixed text-on-tertiary' : 'bg-primary-fixed hover:bg-secondary-fixed' }}" style="height: {{ $heightPct }}%;">
                                @if($day['is_today'])
                                    <div class="text-[10px] font-bold text-center py-1 uppercase tracking-tighter">TODAY</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-between px-4 mt-2 font-label-bold text-label-bold text-on-surface-variant uppercase text-xs">
                    @foreach($salesLast7Days as $day)
                        <span class="{{ $day['is_today'] ? 'font-bold text-tertiary underline' : '' }}">
                            {{ $day['day'] }} {{ $day['is_today'] ? '(TODAY)' : '' }}
                        </span>
                    @endforeach
                </div>
            </div>

            <!-- Recent Orders Table -->
            <div class="col-span-12 bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] mt-8 overflow-x-auto">
                <div class="p-6 border-b-border-width border-on-background flex justify-between items-center bg-inverse-on-surface">
                    <h3 class="font-headline-md text-headline-md uppercase text-on-background">Recent Transactions</h3>
                    <a href="{{ route('admin.orders') }}" class="bg-on-background text-on-secondary font-button text-button uppercase px-4 py-2 border-border-width border-transparent hover:bg-surface hover:text-on-background hover:border-on-background transition-all">View All Orders</a>
                </div>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b-border-width border-on-background bg-surface-variant">
                            <th class="p-4 font-label-bold text-label-bold uppercase text-on-background">Order ID</th>
                            <th class="p-4 font-label-bold text-label-bold uppercase text-on-background">Customer</th>
                            <th class="p-4 font-label-bold text-label-bold uppercase text-on-background">Item</th>
                            <th class="p-4 font-label-bold text-label-bold uppercase text-on-background">Amount</th>
                            <th class="p-4 font-label-bold text-label-bold uppercase text-on-background">Status</th>
                        </tr>
                    </thead>
                    <tbody class="font-body-md text-body-md">
                        @if(isset($recentOrders) && count($recentOrders) > 0)
                            @foreach($recentOrders as $order)
                                <tr class="border-b-border-width border-on-background hover:bg-surface-container-low transition-colors">
                                    <td class="p-4 font-bold">#{{ $order->tracking_reference }}</td>
                                    <td class="p-4">{{ $order->customer_email }}</td>
                                    <td class="p-4">
                                        {{ $order->orderItems->first()?->product?->name ?? 'Volt Hardware Unit' }}
                                    </td>
                                    <td class="p-4 font-bold">${{ number_format($order->total_amount, 2) }}</td>
                                    <td class="p-4">
                                        <span class="inline-block bg-secondary-fixed text-on-background font-label-bold text-label-bold uppercase px-3 py-1 border-2 border-on-background">
                                            {{ str_replace('_', ' ', $order->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" class="p-6 text-center text-on-surface-variant uppercase font-bold">No orders recorded in database yet.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
@endsection
