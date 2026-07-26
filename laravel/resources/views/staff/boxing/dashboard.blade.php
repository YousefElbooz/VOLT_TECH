@extends('layouts.app')

@section('title', 'Boxing & Packaging Dashboard')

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
                <h1 class="font-display-lg text-display-lg text-on-background uppercase tracking-tight">Boxing & Packaging</h1>
                <p class="text-xs uppercase text-on-surface-variant font-bold tracking-widest mt-1">LOGGED IN AS: {{ auth()->user()->email }} (BOXING)</p>
            </div>
        </header>

        <section class="mb-12">
            <h2 class="font-headline-md text-headline-md uppercase tracking-wide mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-3xl">inventory</span>
                Pending Packaging
            </h2>
            <div class="bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-secondary-fixed text-on-secondary-fixed border-b-border-width border-on-background">
                            <th class="p-4 font-label-bold uppercase">Order #</th>
                            <th class="p-4 font-label-bold uppercase">Customer</th>
                            <th class="p-4 font-label-bold uppercase">Items</th>
                            <th class="p-4 font-label-bold uppercase">Status</th>
                            <th class="p-4 font-label-bold uppercase text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingPackaging as $order)
                            <tr class="border-b-border-width border-on-background hover:bg-surface-variant transition-colors">
                                <td class="p-4 font-bold">{{ $order->tracking_reference }}</td>
                                <td class="p-4">{{ $order->user->name ?? $order->customer_email }}</td>
                                <td class="p-4 font-body-sm text-xs">
                                    <ul class="list-disc pl-4">
                                    @foreach($order->orderItems as $item)
                                        <li>{{ $item->quantity }}x {{ $item->product->name ?? 'Unknown' }}</li>
                                    @endforeach
                                    </ul>
                                </td>
                                <td class="p-4">
                                    <span class="inline-block px-2 py-1 bg-tertiary-fixed text-on-tertiary-fixed text-[10px] font-bold tracking-widest uppercase border border-on-background">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="p-4 text-right">
                                    <form action="{{ route('staff.boxing.package', $order->id) }}" method="POST" class="inline-flex items-center gap-2">
                                        @csrf
                                        <select name="delivery_person_id" required class="p-2 border-2 border-on-background bg-background font-body-sm text-sm uppercase outline-none focus:ring-2 focus:ring-primary-fixed cursor-pointer">
                                            <option value="" disabled selected>Assign Delivery</option>
                                            @foreach($deliveryStaff as $staff)
                                                <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                                            @endforeach
                                        </select>
                                        <input type="number" name="estimated_days" value="5" min="1" max="30" class="p-2 border-2 border-on-background bg-background font-body-sm text-sm w-16" title="Estimated Days">
                                        <button type="submit" class="bg-primary text-on-primary border-2 border-black px-4 py-2 font-button text-xs uppercase shadow-[2px_2px_0px_0px_#000000] hover:translate-x-0.5 hover:translate-y-0.5 active:translate-x-0.5 active:translate-y-0.5 transition-all">
                                            Package
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-on-surface-variant font-label-lg uppercase">No orders pending packaging.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                @if($pendingPackaging->hasPages())
                    <div class="p-4 border-t-border-width border-on-background bg-surface-container-low">
                        {{ $pendingPackaging->links() }}
                    </div>
                @endif
            </div>
        </section>

        <section>
            <h2 class="font-headline-md text-headline-md uppercase tracking-wide mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-3xl">check_box</span>
                Recently Packaged (Awaiting Transit)
            </h2>
            <div class="bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-primary-fixed text-on-primary-fixed border-b-border-width border-on-background">
                            <th class="p-4 font-label-bold uppercase">Order #</th>
                            <th class="p-4 font-label-bold uppercase">Packaged At</th>
                            <th class="p-4 font-label-bold uppercase">Delivery Assigned</th>
                            <th class="p-4 font-label-bold uppercase text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($packaged as $order)
                            <tr class="border-b-border-width border-on-background hover:bg-surface-variant transition-colors">
                                <td class="p-4 font-bold">{{ $order->tracking_reference }}</td>
                                <td class="p-4 text-sm">{{ $order->packaged_at->format('M d, Y H:i') }}</td>
                                <td class="p-4 font-bold text-sm">{{ $order->deliveryPerson->name ?? 'N/A' }}</td>
                                <td class="p-4 text-right">
                                    <form action="{{ route('staff.boxing.transit', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-secondary text-on-secondary border-2 border-black px-4 py-2 font-button text-xs uppercase shadow-[2px_2px_0px_0px_#000000] hover:translate-x-0.5 hover:translate-y-0.5 transition-all">
                                            Handover to Transit
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-8 text-center text-on-surface-variant font-label-lg uppercase">No recently packaged orders.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
@endsection
