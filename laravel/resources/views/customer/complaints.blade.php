@extends('layouts.app')

@section('title', 'My Complaints - VOLT_TECH')

@section('content')
<div class="max-w-7xl mx-auto px-grid-margin py-stack-lg">
    <header class="mb-8 border-b-border-width border-on-background pb-4">
        <h1 class="font-display-lg text-display-lg text-on-background uppercase tracking-tight">Support / Complaints</h1>
        <p class="font-body-md text-on-surface-variant mt-2">File a new complaint or track the status of your existing tickets.</p>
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
        <!-- New Complaint Form -->
        <div class="lg:col-span-1">
            <div class="bg-surface border-border-width border-on-background shadow-[6px_6px_0px_0px_#000000] p-6 sticky top-24">
                <h2 class="font-headline-sm text-headline-sm uppercase mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined">support_agent</span>
                    File a Complaint
                </h2>
                <form action="{{ route('complaints.store') }}" method="POST" class="flex flex-col gap-4">
                    @csrf
                    @if(request('order_id'))
                        <input type="hidden" name="order_id" value="{{ request('order_id') }}">
                    @endif
                    @if(request('cancellation_request_id'))
                        <input type="hidden" name="cancellation_request_id" value="{{ request('cancellation_request_id') }}">
                    @endif

                    <div class="flex flex-col gap-2">
                        <label for="subject" class="font-label-bold uppercase text-on-background">Subject <span class="text-error">*</span></label>
                        <input type="text" name="subject" id="subject" required class="p-3 bg-background border-2 border-on-background font-body-md shadow-[inset_2px_2px_0px_0px_rgba(0,0,0,0.1)] focus:outline-none focus:ring-2 focus:ring-primary-fixed focus:border-primary-fixed transition-all" placeholder="E.g. Refund not received">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="body" class="font-label-bold uppercase text-on-background">Details <span class="text-error">*</span></label>
                        <textarea name="body" id="body" rows="5" required class="p-3 bg-background border-2 border-on-background font-body-md shadow-[inset_2px_2px_0px_0px_rgba(0,0,0,0.1)] focus:outline-none focus:ring-2 focus:ring-primary-fixed focus:border-primary-fixed transition-all" placeholder="Please describe the issue in detail..."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-primary text-on-primary border-2 border-on-background px-6 py-4 font-button text-button uppercase shadow-[4px_4px_0px_0px_#000000] hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] active:translate-x-1 active:translate-y-1 transition-all mt-4">
                        Submit Ticket
                    </button>
                </form>
            </div>
        </div>

        <!-- Complaint History -->
        <div class="lg:col-span-2">
            <h2 class="font-headline-sm text-headline-sm uppercase mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined">history</span>
                Your Ticket History
            </h2>
            
            <div class="flex flex-col gap-4">
                @forelse($complaints as $complaint)
                    <div class="bg-surface border-border-width border-on-background p-6 shadow-[4px_4px_0px_0px_#000000] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-[2px_2px_0px_0px_#000000] transition-all">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="font-headline-sm uppercase">{{ $complaint->subject }}</h3>
                                <p class="text-xs font-mono text-on-surface-variant mt-1">TICKET #{{ str_pad($complaint->id, 5, '0', STR_PAD_LEFT) }} • {{ $complaint->created_at->format('M d, Y') }}</p>
                            </div>
                            @php
                                $statusColors = [
                                    'open' => 'bg-error text-on-error',
                                    'under_review' => 'bg-tertiary-fixed text-on-tertiary-fixed',
                                    'resolved' => 'bg-primary-fixed text-on-primary-fixed',
                                    'closed' => 'bg-surface-variant text-on-surface-variant',
                                ];
                                $colorClass = $statusColors[$complaint->status] ?? 'bg-surface text-on-surface';
                            @endphp
                            <span class="inline-block px-3 py-1 {{ $colorClass }} font-label-bold text-xs uppercase border-2 border-on-background">
                                {{ str_replace('_', ' ', $complaint->status) }}
                            </span>
                        </div>
                        <p class="font-body-md text-on-background bg-background p-4 border border-on-surface-variant/30 italic">
                            "{{ $complaint->body }}"
                        </p>
                        @if($complaint->admin_notes)
                            <div class="mt-4 p-4 bg-primary-container text-on-primary-container border-l-4 border-primary">
                                <p class="font-label-bold uppercase text-[10px] tracking-widest mb-1">Admin Response</p>
                                <p class="font-body-sm">{{ $complaint->admin_notes }}</p>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="bg-surface border-2 border-dashed border-on-surface-variant p-12 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-4xl mb-2">inbox</span>
                        <p class="font-headline-sm uppercase">No Complaints Found</p>
                        <p class="font-body-sm mt-2">You haven't filed any support tickets yet.</p>
                    </div>
                @endforelse
            </div>
            
            @if($complaints->hasPages())
                <div class="mt-8">
                    {{ $complaints->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
