@extends('layouts.app')

@section('title', 'Notifications - VOLT_TECH')

@section('content')
<div class="max-w-4xl mx-auto px-grid-margin py-stack-lg">
    <header class="mb-8 border-b-border-width border-on-background pb-4 flex justify-between items-end">
        <div>
            <h1 class="font-display-lg text-display-lg text-on-background uppercase tracking-tight flex items-center gap-2">
                <span class="material-symbols-outlined text-4xl">notifications</span>
                Notifications
            </h1>
            <p class="font-body-md text-on-surface-variant mt-2">You have {{ $unreadCount }} unread notifications.</p>
        </div>
        @if($unreadCount > 0)
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="bg-primary text-on-primary border-2 border-on-background px-4 py-2 font-button text-xs uppercase shadow-[2px_2px_0px_0px_#000000] hover:translate-x-0.5 hover:translate-y-0.5 transition-all">
                    Mark All Read
                </button>
            </form>
        @endif
    </header>

    @if(session('success'))
        <div class="bg-secondary-fixed text-on-background p-4 font-button uppercase border-border-width border-on-background mb-8 shadow-[4px_4px_0px_0px_#000000]">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col gap-4">
        @forelse($notifications as $notif)
            <div class="bg-surface border-border-width border-on-background p-6 shadow-[4px_4px_0px_0px_#000000] {{ !$notif->isRead() ? 'border-l-8 border-l-primary-fixed bg-surface-container-low' : 'opacity-75' }}">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-headline-sm uppercase {{ !$notif->isRead() ? 'text-primary' : 'text-on-background' }} flex items-center gap-2">
                        @if($notif->type === 'bad_review')
                            <span class="material-symbols-outlined text-error">star_half</span>
                        @elseif(str_contains($notif->type, 'cancellation'))
                            <span class="material-symbols-outlined text-error">cancel</span>
                        @elseif(str_contains($notif->type, 'complaint'))
                            <span class="material-symbols-outlined text-tertiary">report_problem</span>
                        @elseif($notif->type === 'order_status_changed')
                            <span class="material-symbols-outlined text-secondary">local_shipping</span>
                        @else
                            <span class="material-symbols-outlined">info</span>
                        @endif
                        {{ $notif->title }}
                    </h3>
                    <div class="flex items-center gap-4">
                        <span class="text-xs font-mono text-on-surface-variant">{{ $notif->created_at->diffForHumans() }}</span>
                        @if(!$notif->isRead())
                            <form action="{{ route('notifications.read', $notif->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-xs uppercase font-bold text-primary hover:underline">Mark Read</button>
                            </form>
                        @endif
                    </div>
                </div>
                
                <p class="font-body-md text-on-background mt-2">
                    {{ $notif->body }}
                </p>
                
                @if($notif->data && is_array($notif->data) && count($notif->data) > 0)
                    <div class="mt-4 p-3 bg-background border border-on-surface-variant/30 text-xs font-mono text-on-surface-variant">
                        @foreach($notif->data as $key => $value)
                            <span class="mr-4"><strong>{{ strtoupper($key) }}:</strong> {{ is_array($value) ? json_encode($value) : $value }}</span>
                        @endforeach
                    </div>
                @endif
                
                <!-- Action Links Based on Notification Type -->
                @if(auth()->user()->isStaff())
                    @if($notif->type === 'bad_review')
                        <a href="{{ route('staff.moderator.reviews') }}" class="inline-block mt-4 text-xs font-bold uppercase text-primary hover:underline">Go to Reviews &rarr;</a>
                    @elseif(str_contains($notif->type, 'cancellation'))
                        <a href="{{ route('admin.cancellations') }}" class="inline-block mt-4 text-xs font-bold uppercase text-primary hover:underline">View Cancellations &rarr;</a>
                    @elseif(str_contains($notif->type, 'complaint'))
                        <a href="{{ route('admin.complaints') }}" class="inline-block mt-4 text-xs font-bold uppercase text-primary hover:underline">View Complaints &rarr;</a>
                    @endif
                @else
                    @if(str_contains($notif->type, 'cancellation_request') && isset($notif->data['cancellation_request_id']))
                        <a href="{{ route('cancellations.negotiation', $notif->data['cancellation_request_id']) }}" class="inline-block mt-4 text-xs font-bold uppercase text-primary hover:underline">Review Cancellation &rarr;</a>
                    @elseif(str_contains($notif->type, 'order_status_changed'))
                        <a href="{{ route('track.order') }}" class="inline-block mt-4 text-xs font-bold uppercase text-primary hover:underline">Track Order &rarr;</a>
                    @elseif(str_contains($notif->type, 'complaint'))
                        <a href="{{ route('complaints.index') }}" class="inline-block mt-4 text-xs font-bold uppercase text-primary hover:underline">View Complaints &rarr;</a>
                    @endif
                @endif
            </div>
        @empty
            <div class="bg-surface border-2 border-dashed border-on-surface-variant p-12 text-center text-on-surface-variant">
                <span class="material-symbols-outlined text-4xl mb-2">notifications_off</span>
                <p class="font-headline-sm uppercase">All Caught Up</p>
                <p class="font-body-sm mt-2">You don't have any notifications at the moment.</p>
            </div>
        @endforelse
    </div>
    
    @if($notifications->hasPages())
        <div class="mt-8">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
