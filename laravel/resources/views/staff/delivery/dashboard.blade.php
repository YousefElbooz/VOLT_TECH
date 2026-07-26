@extends('layouts.app')

@section('title', 'Delivery Dashboard')

@push('styles')
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 1, 'wght' 700;
    }
</style>
@endpush

@section('content')
<div class="flex flex-1 overflow-hidden min-h-[calc(100vh-80px)]">
    @include('partials.staff_sidebar')

    <main class="flex-1 overflow-y-auto p-grid-margin bg-background">
        <header class="mb-8 border-b-border-width border-on-background pb-4 flex justify-between items-end">
            <div>
                <h1 class="font-display-lg text-display-lg text-on-background uppercase tracking-tight">Delivery Operations</h1>
                <p class="text-xs uppercase text-on-surface-variant font-bold tracking-widest mt-1">LOGGED IN AS: {{ auth()->user()->email }} ({{ $isHead ? 'HEAD DELIVERY' : 'DELIVERY' }})</p>
            </div>
            @if($isHead && $overdueCount > 0)
                <div class="font-label-bold text-label-bold bg-error text-on-error px-4 py-2 border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000] animate-pulse">
                    {{ $overdueCount }} OVERDUE DELIVERIES
                </div>
            @endif
        </header>

        <section class="mb-12">
            <h2 class="font-headline-md text-headline-md uppercase tracking-wide mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-3xl">local_shipping</span>
                Active Deliveries
            </h2>
            <div class="bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-secondary-fixed text-on-secondary-fixed border-b-border-width border-on-background">
                                <th class="p-4 font-label-bold uppercase">Order #</th>
                                <th class="p-4 font-label-bold uppercase">Customer Address</th>
                                <th class="p-4 font-label-bold uppercase">Estimated By</th>
                                <th class="p-4 font-label-bold uppercase">Status</th>
                                <th class="p-4 font-label-bold uppercase text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activeDeliveries as $order)
                                @php
                                    $isOverdue = $order->estimated_delivery_at && $order->estimated_delivery_at->isPast();
                                @endphp
                                <tr class="border-b-border-width border-on-background hover:bg-surface-variant transition-colors {{ $isOverdue ? 'bg-errorContainer text-on-errorContainer' : '' }}">
                                    <td class="p-4 font-bold">{{ $order->tracking_reference }}</td>
                                    <td class="p-4">
                                        <p class="font-bold">{{ $order->user->name ?? $order->customer_email }}</p>
                                        <p class="text-xs">{{ $order->shipping_address }}</p>
                                        <p class="text-xs">{{ $order->city }}, {{ $order->zip_code }}, {{ $order->country }}</p>
                                        <p class="text-xs font-bold mt-1">📞 {{ $order->customer_phone }}</p>
                                    </td>
                                    <td class="p-4 text-sm font-bold {{ $isOverdue ? 'text-error' : '' }}">
                                        {{ $order->estimated_delivery_at ? $order->estimated_delivery_at->format('M d, Y') : 'N/A' }}
                                        @if($isOverdue)
                                            <span class="block text-[10px] uppercase mt-1">OVERDUE</span>
                                        @endif
                                    </td>
                                    <td class="p-4">
                                        <span class="inline-block px-2 py-1 bg-tertiary-fixed text-on-tertiary-fixed text-[10px] font-bold tracking-widest uppercase border border-on-background">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right">
                                        <form action="{{ route('staff.delivery.mark-delivered', $order->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-primary text-on-primary border-2 border-black px-4 py-2 font-button text-xs uppercase shadow-[2px_2px_0px_0px_#000000] hover:translate-x-0.5 hover:translate-y-0.5 transition-all">
                                                Mark Delivered
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-on-surface-variant font-label-lg uppercase">No active deliveries.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($activeDeliveries->hasPages())
                    <div class="p-4 border-t-border-width border-on-background bg-surface-container-low">
                        {{ $activeDeliveries->links() }}
                    </div>
                @endif
            </div>
        </section>

        <section>
            <h2 class="font-headline-md text-headline-md uppercase tracking-wide mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-3xl">task_alt</span>
                Recently Delivered
            </h2>
            <div class="bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-primary-fixed text-on-primary-fixed border-b-border-width border-on-background">
                            <th class="p-4 font-label-bold uppercase">Order #</th>
                            <th class="p-4 font-label-bold uppercase">Customer</th>
                            <th class="p-4 font-label-bold uppercase">Delivered At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentDelivered as $order)
                            <tr class="border-b-border-width border-on-background hover:bg-surface-variant transition-colors">
                                <td class="p-4 font-bold">{{ $order->tracking_reference }}</td>
                                <td class="p-4">{{ $order->user->name ?? $order->customer_email }}</td>
                                <td class="p-4 text-sm">{{ $order->delivered_at ? $order->delivered_at->format('M d, Y H:i') : 'Unknown' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-8 text-center text-on-surface-variant font-label-lg uppercase">No recent deliveries.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
@endsection
