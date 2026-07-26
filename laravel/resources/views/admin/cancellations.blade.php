@extends('layouts.app')

@section('title', 'Admin Cancellations - VOLT_TECH')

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
                <h1 class="font-display-lg text-display-lg text-on-background uppercase tracking-tight">Cancellations & Refunds</h1>
                <p class="text-xs uppercase text-on-surface-variant font-bold tracking-widest mt-1">LOGGED IN AS: {{ auth()->user()->email }} (SUPER ADMIN)</p>
            </div>
        </header>

        @if(session('success'))
            <div class="bg-secondary-fixed text-on-background p-4 font-button uppercase border-border-width border-on-background mb-6 shadow-[2px_2px_0px_0px_#000000]">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-secondary-fixed text-on-secondary-fixed border-b-border-width border-on-background">
                        <th class="p-4 font-label-bold uppercase">Order #</th>
                        <th class="p-4 font-label-bold uppercase">Requester</th>
                        <th class="p-4 font-label-bold uppercase">Reason</th>
                        <th class="p-4 font-label-bold uppercase">Proposed Refund</th>
                        <th class="p-4 font-label-bold uppercase">Status</th>
                        <th class="p-4 font-label-bold uppercase">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cancellations as $cr)
                        <tr class="border-b-border-width border-on-background hover:bg-surface-variant transition-colors">
                            <td class="p-4 font-bold">{{ $cr->order->tracking_reference ?? 'N/A' }}</td>
                            <td class="p-4">
                                <span class="block">{{ $cr->requester->name ?? 'Unknown' }}</span>
                                <span class="text-[10px] uppercase font-bold tracking-widest px-2 bg-on-background text-background">
                                    {{ $cr->requester_role }}
                                </span>
                            </td>
                            <td class="p-4 font-body-sm text-sm italic w-1/3">"{{ $cr->reason }}"</td>
                            <td class="p-4 font-bold text-lg">${{ $cr->proposed_refund }}</td>
                            <td class="p-4">
                                @if($cr->status === 'pending' || $cr->status === 'negotiating')
                                    <span class="inline-block px-2 py-1 bg-tertiary-fixed text-on-tertiary-fixed text-[10px] font-bold tracking-widest uppercase border border-on-background">
                                        {{ $cr->status }}
                                    </span>
                                @elseif($cr->status === 'approved')
                                    <span class="inline-block px-2 py-1 bg-secondary text-on-secondary text-[10px] font-bold tracking-widest uppercase border border-on-background">
                                        APPROVED
                                    </span>
                                @else
                                    <span class="inline-block px-2 py-1 bg-error text-on-error text-[10px] font-bold tracking-widest uppercase border border-on-background">
                                        REJECTED
                                    </span>
                                @endif
                            </td>
                            <td class="p-4">
                                @if($cr->status === 'pending' && $cr->requester_role === 'customer')
                                    <div class="flex gap-2">
                                        <form action="{{ route('admin.cancellations.approve', $cr->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="refund_amount" value="{{ $cr->proposed_refund }}">
                                            <button type="submit" class="p-2 bg-primary text-on-primary border border-on-background shadow-[2px_2px_0px_0px_#000000] hover:translate-x-0.5 hover:translate-y-0.5 transition-all text-xs font-bold uppercase" title="Approve">
                                                <span class="material-symbols-outlined text-sm">check</span>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.cancellations.reject', $cr->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="p-2 bg-error text-on-error border border-on-background shadow-[2px_2px_0px_0px_#000000] hover:translate-x-0.5 hover:translate-y-0.5 transition-all text-xs font-bold uppercase" title="Reject">
                                                <span class="material-symbols-outlined text-sm">close</span>
                                            </button>
                                        </form>
                                    </div>
                                @elseif($cr->status === 'negotiating')
                                    <span class="text-xs uppercase font-bold text-on-surface-variant">Awaiting Customer</span>
                                @else
                                    <span class="text-xs uppercase font-bold text-on-surface-variant">Resolved</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-on-surface-variant font-label-lg uppercase">No cancellation requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if($cancellations->hasPages())
                <div class="p-4 border-t-border-width border-on-background bg-surface-container-low">
                    {{ $cancellations->links() }}
                </div>
            @endif
        </div>
    </main>
</div>
@endsection
