@extends('layouts.app')

@section('title', 'Cancellation Negotiation - VOLT_TECH')

@section('content')
<div class="max-w-4xl mx-auto px-grid-margin py-stack-lg">
    <header class="mb-8 border-b-border-width border-on-background pb-4">
        <h1 class="font-display-lg text-display-lg text-on-background uppercase tracking-tight flex items-center gap-2">
            <span class="material-symbols-outlined text-4xl text-error">warning</span>
            Cancellation Review
        </h1>
        <p class="font-body-md text-on-surface-variant mt-2">Order #{{ $cr->order->tracking_reference ?? 'Unknown' }}</p>
    </header>

    @if(session('success'))
        <div class="bg-secondary-fixed text-on-background p-4 font-button uppercase border-border-width border-on-background mb-8 shadow-[4px_4px_0px_0px_#000000]">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="bg-error text-on-error p-4 font-button uppercase border-border-width border-on-background mb-8 shadow-[4px_4px_0px_0px_#000000]">
            <ul class="list-disc pl-4">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] p-6 mb-8">
        <div class="flex justify-between items-start border-b-2 border-on-background pb-4 mb-4">
            <div>
                <h2 class="font-headline-sm uppercase text-on-background">Admin Initiated Cancellation</h2>
                <p class="text-xs font-mono text-on-surface-variant mt-1">INITIATED: {{ $cr->created_at->format('M d, Y H:i') }}</p>
            </div>
            <span class="bg-tertiary-fixed text-on-tertiary-fixed px-3 py-1 font-label-bold text-xs uppercase border-2 border-on-background">
                {{ str_replace('_', ' ', $cr->status) }}
            </span>
        </div>

        <div class="mb-6">
            <h3 class="font-label-bold uppercase text-on-surface-variant text-[10px] tracking-widest mb-1">Reason for Cancellation</h3>
            <p class="font-body-lg text-on-background bg-background p-4 border border-on-surface-variant/30 italic">
                "{{ $cr->reason }}"
            </p>
        </div>

        <div class="mb-8 p-4 bg-primary-container text-on-primary-container border-2 border-primary-fixed flex items-center justify-between">
            <div>
                <h3 class="font-label-bold uppercase text-[10px] tracking-widest mb-1">Proposed Refund</h3>
                <p class="font-display-md text-3xl font-bold">${{ $cr->proposed_refund }}</p>
                <p class="text-xs mt-1">Original Order Total: ${{ $cr->order->total_amount ?? '0.00' }}</p>
            </div>
            <span class="material-symbols-outlined text-5xl opacity-50">payments</span>
        </div>

        @if($cr->status === 'negotiating')
            <div class="flex flex-col sm:flex-row gap-4 border-t-2 border-on-background pt-6">
                <form action="{{ route('cancellations.accept-refund', $cr->id) }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full bg-primary text-on-primary border-2 border-on-background px-6 py-4 font-button text-button uppercase shadow-[4px_4px_0px_0px_#000000] hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] active:translate-x-1 active:translate-y-1 transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">check_circle</span>
                        Accept Refund & Cancel
                    </button>
                </form>

                <a href="{{ route('complaints.index', ['order_id' => $cr->order_id, 'cancellation_request_id' => $cr->id]) }}" class="flex-1 bg-surface-variant text-on-surface-variant border-2 border-on-background px-6 py-4 font-button text-button uppercase shadow-[4px_4px_0px_0px_#000000] hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] active:translate-x-1 active:translate-y-1 transition-all flex items-center justify-center gap-2 text-center">
                    <span class="material-symbols-outlined">report_problem</span>
                    Reject & File Complaint
                </a>
            </div>
        @elseif($cr->status === 'approved')
            <div class="bg-secondary text-on-secondary p-4 text-center font-bold uppercase border-2 border-on-background shadow-[2px_2px_0px_0px_#000000]">
                Refund Accepted and Order Cancelled.
            </div>
        @endif
    </div>

    @if($complaints->count() > 0)
        <h2 class="font-headline-sm text-headline-sm uppercase mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined">history</span>
            Related Complaints
        </h2>
        <div class="flex flex-col gap-4">
            @foreach($complaints as $complaint)
                <div class="bg-surface border-border-width border-on-background p-4 shadow-[4px_4px_0px_0px_#000000]">
                    <div class="flex justify-between">
                        <h3 class="font-headline-sm uppercase text-sm">{{ $complaint->subject }}</h3>
                        <span class="text-xs uppercase font-bold">{{ $complaint->status }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
