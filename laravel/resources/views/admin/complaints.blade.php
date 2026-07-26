@extends('layouts.app')

@section('title', 'Admin Complaints - VOLT_TECH')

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
                <h1 class="font-display-lg text-display-lg text-on-background uppercase tracking-tight">Customer Complaints</h1>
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
                        <th class="p-4 font-label-bold uppercase">Ticket ID</th>
                        <th class="p-4 font-label-bold uppercase">Customer</th>
                        <th class="p-4 font-label-bold uppercase">Subject & Details</th>
                        <th class="p-4 font-label-bold uppercase">Status</th>
                        <th class="p-4 font-label-bold uppercase">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($complaints as $complaint)
                        <tr class="border-b-border-width border-on-background hover:bg-surface-variant transition-colors">
                            <td class="p-4 font-bold">#{{ str_pad($complaint->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="p-4 font-bold">{{ $complaint->user->name ?? 'Unknown' }}</td>
                            <td class="p-4 w-1/2">
                                <p class="font-bold text-sm uppercase">{{ $complaint->subject }}</p>
                                <p class="text-xs italic text-on-surface-variant mt-1">"{{ $complaint->body }}"</p>
                                @if($complaint->order_id)
                                    <p class="text-[10px] font-mono mt-2 bg-primary-container inline-block px-1 border border-black">REF ORDER: {{ $complaint->order->tracking_reference ?? $complaint->order_id }}</p>
                                @endif
                                @if($complaint->cancellation_request_id)
                                    <p class="text-[10px] font-mono mt-1 bg-tertiary-container inline-block px-1 border border-black">REF CANCEL REQ: #{{ $complaint->cancellation_request_id }}</p>
                                @endif
                            </td>
                            <td class="p-4">
                                @php
                                    $statusColors = [
                                        'open' => 'bg-error text-on-error',
                                        'under_review' => 'bg-tertiary-fixed text-on-tertiary-fixed',
                                        'resolved' => 'bg-primary-fixed text-on-primary-fixed',
                                        'closed' => 'bg-surface-variant text-on-surface-variant',
                                    ];
                                    $colorClass = $statusColors[$complaint->status] ?? 'bg-surface text-on-surface';
                                @endphp
                                <span class="inline-block px-2 py-1 {{ $colorClass }} text-[10px] font-bold tracking-widest uppercase border border-on-background">
                                    {{ str_replace('_', ' ', $complaint->status) }}
                                </span>
                            </td>
                            <td class="p-4">
                                <form action="{{ route('admin.complaints.resolve', $complaint->id) }}" method="POST" class="flex flex-col gap-2">
                                    @csrf
                                    <select name="status" class="p-2 border-2 border-on-background bg-background font-body-sm text-sm uppercase outline-none focus:ring-2 focus:ring-primary-fixed cursor-pointer">
                                        <option value="open" {{ $complaint->status === 'open' ? 'selected' : '' }}>Open</option>
                                        <option value="under_review" {{ $complaint->status === 'under_review' ? 'selected' : '' }}>Under Review</option>
                                        <option value="resolved" {{ $complaint->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                        <option value="closed" {{ $complaint->status === 'closed' ? 'selected' : '' }}>Closed</option>
                                    </select>
                                    <textarea name="admin_notes" rows="2" placeholder="Admin Notes..." class="p-2 border-2 border-on-background bg-background font-body-sm text-sm outline-none focus:ring-2 focus:ring-primary-fixed">{{ $complaint->admin_notes }}</textarea>
                                    <button type="submit" class="bg-primary text-on-primary border-2 border-black px-4 py-2 font-button text-xs uppercase shadow-[2px_2px_0px_0px_#000000] hover:translate-x-0.5 hover:translate-y-0.5 active:translate-x-0.5 active:translate-y-0.5 transition-all">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-on-surface-variant font-label-lg uppercase">No complaints found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if($complaints->hasPages())
                <div class="p-4 border-t-border-width border-on-background bg-surface-container-low">
                    {{ $complaints->links() }}
                </div>
            @endif
        </div>
    </main>
</div>
@endsection
