@extends('layouts.app')

@section('title', 'Customer Retention & History - VOLT_TECH')

@section('content')
<div class="flex flex-1 overflow-hidden min-h-[calc(100vh-80px)]">
    <!-- Sidebar Navigation -->
    @include('partials.staff_sidebar')

    <!-- Main Panel -->
    <main class="flex-1 overflow-y-auto p-grid-margin bg-background">
        <header class="mb-8 border-b-border-width border-on-background pb-4 flex justify-between items-end">
            <div>
                <h1 class="font-display-lg text-display-lg text-on-background uppercase tracking-tight">Customer Retention</h1>
                <p class="text-xs uppercase text-on-surface-variant font-bold tracking-widest mt-1">SORTED BY LAST ORDER DATE ASCENDING (DORMANT / LONG-TIME NO ORDER CUSTOMERS AT TOP)</p>
            </div>
            <div class="font-label-bold text-label-bold bg-tertiary text-on-tertiary px-4 py-2 border-border-width border-on-background shadow-[4px_4px_0px_0px_#000000]">
                TOTAL CUSTOMERS: {{ count($customers) }}
            </div>
        </header>

        <div class="bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b-border-width border-on-background bg-surface-variant">
                        <th class="p-4 font-label-bold uppercase">Customer Profile</th>
                        <th class="p-4 font-label-bold uppercase">Phone</th>
                        <th class="p-4 font-label-bold uppercase">Total Orders</th>
                        <th class="p-4 font-label-bold uppercase">Total Lifetime Spent</th>
                        <th class="p-4 font-label-bold uppercase">Last Order Date (Asc)</th>
                        <th class="p-4 font-label-bold uppercase">Retention Action</th>
                    </tr>
                </thead>
                <tbody class="font-body-md">
                    @if(count($customers) > 0)
                        @foreach($customers as $cust)
                            <tr class="border-b-border-width border-on-background hover:bg-surface-container-low transition-colors {{ !$cust->last_order_date ? 'bg-tertiary-container/30' : '' }}">
                                <td class="p-4 font-bold">
                                    <span class="block uppercase">{{ $cust->name ?? 'CUSTOMER' }}</span>
                                    <span class="text-xs text-on-surface-variant font-mono uppercase">{{ $cust->email }}</span>
                                </td>
                                <td class="p-4 font-mono text-xs uppercase">{{ $cust->phone ?? 'N/A' }}</td>
                                <td class="p-4 font-bold text-base">{{ $cust->order_count }} ORDERS</td>
                                <td class="p-4 font-bold">${{ number_format($cust->total_spent, 2) }}</td>
                                <td class="p-4 font-mono text-xs uppercase font-bold">
                                    @if($cust->last_order_date)
                                        <span class="bg-primary-container border-2 border-black px-2 py-1">
                                            {{ $cust->last_order_date->format('Y-m-d H:i') }} ({{ $cust->last_order_date->diffForHumans() }})
                                        </span>
                                    @else
                                        <span class="bg-tertiary text-on-tertiary border-2 border-black px-2 py-1">
                                            NEVER ORDERED
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <a href="mailto:{{ $cust->email }}?subject=Special%20Offer%20from%20VOLT_TECH" class="inline-flex items-center gap-1 bg-tertiary text-on-tertiary border-2 border-black px-3 py-1 font-button text-xs uppercase hover:bg-black transition-colors brutal-shadow-sm">
                                        <span class="material-symbols-outlined text-xs">mail</span>
                                        Contact Customer
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="p-6 text-center text-on-surface-variant uppercase font-bold">No customer profiles registered.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </main>
</div>
@endsection
