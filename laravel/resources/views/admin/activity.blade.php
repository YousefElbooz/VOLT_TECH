@extends('layouts.app')

@section('title', 'System_Activity_Log - VOLT_TECH Admin')

@section('content')
<div class="flex flex-1 overflow-hidden min-h-[calc(100vh-80px)]">
    <!-- Sidebar Navigation -->
    @include('partials.staff_sidebar')

    <!-- Main Canvas -->
    <main class="flex-1 p-grid-margin bg-surface-container-low overflow-x-hidden overflow-y-auto">
        <div class="max-w-7xl mx-auto space-y-stack-lg">
            <!-- Page Header -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-gutter border-b-border-width border-on-background pb-4">
                <div class="space-y-2">
                    <h1 class="font-display-lg text-display-lg uppercase tracking-tighter text-on-background">System_Activity_Log</h1>
                    <p class="font-body-lg text-on-surface-variant max-w-2xl">Real-time surveillance of hardware transactions, administrative updates, user authentications, and automated system protocols.</p>
                </div>
                <a href="{{ route('admin.activity.export') }}" class="neo-border bg-on-background text-primary-fixed px-6 py-3 font-button uppercase neo-shadow hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] transition-all flex items-center gap-2 cursor-pointer font-bold">
                    <span class="material-symbols-outlined">download</span>
                    Export CSV
                </a>
            </div>

            <!-- Filters Bento Form -->
            <form action="{{ route('admin.activity') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-gutter">
                <!-- Search Filter -->
                <div class="md:col-span-2 neo-border bg-surface p-6 neo-shadow space-y-4">
                    <label class="font-label-bold uppercase text-xs">Search Event / Keyword / IP / Email</label>
                    <div class="relative flex gap-2">
                        <input name="search" value="{{ request('search') }}" class="w-full neo-border p-3 font-body-md focus:bg-primary-container focus:outline-none transition-colors text-sm" placeholder="Filter by keyword..." type="text"/>
                        <button type="submit" class="bg-primary-fixed border-4 border-black px-4 font-button uppercase font-bold hover:bg-black hover:text-white transition-colors">
                            SEARCH
                        </button>
                    </div>
                </div>

                <!-- Event Type Filter -->
                <div class="neo-border bg-surface p-6 neo-shadow space-y-4">
                    <label class="font-label-bold uppercase text-xs">Event Type</label>
                    <select name="event_type" onchange="this.form.submit()" class="w-full neo-border p-3 font-button appearance-none bg-surface focus:bg-primary-container outline-none text-xs font-bold uppercase cursor-pointer">
                        <option value="ALL_EVENTS" {{ request('event_type') === 'ALL_EVENTS' || !request('event_type') ? 'selected' : '' }}>ALL_EVENTS</option>
                        @foreach($eventTypes as $type)
                            <option value="{{ $type }}" {{ request('event_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Date Range Pills -->
                <div class="neo-border bg-surface p-6 neo-shadow space-y-4">
                    <label class="font-label-bold uppercase text-xs">Date Range</label>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.activity', array_merge(request()->query(), ['days' => 1])) }}" class="flex-1 neo-border-sm p-2 font-label-bold text-center text-xs uppercase {{ request('days') == 1 ? 'bg-primary-container font-extrabold' : 'bg-surface hover:bg-surface-variant' }}">24H</a>
                        <a href="{{ route('admin.activity', array_merge(request()->query(), ['days' => 7])) }}" class="flex-1 neo-border-sm p-2 font-label-bold text-center text-xs uppercase {{ request('days') == 7 ? 'bg-primary-container font-extrabold' : 'bg-surface hover:bg-surface-variant' }}">7D</a>
                        <a href="{{ route('admin.activity', array_merge(request()->query(), ['days' => 30])) }}" class="flex-1 neo-border-sm p-2 font-label-bold text-center text-xs uppercase {{ request('days') == 30 ? 'bg-primary-container font-extrabold' : 'bg-surface hover:bg-surface-variant' }}">30D</a>
                    </div>
                </div>
            </form>

            <!-- High-Contrast Data Table -->
            <div class="neo-border bg-surface neo-shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-on-background text-primary-fixed font-button uppercase">
                            <tr>
                                <th class="p-4 border-r-2 border-primary-fixed">Timestamp</th>
                                <th class="p-4 border-r-2 border-primary-fixed">Event_Type</th>
                                <th class="p-4 border-r-2 border-primary-fixed">User / Operator</th>
                                <th class="p-4 border-r-2 border-primary-fixed">Details & Telemetry</th>
                                <th class="p-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="font-body-md">
                            @forelse($logs as $log)
                                @php
                                    $isFailure = in_array($log->action, ['LOGIN_FAILED', 'PAYMENT_FAILED', 'UNAUTHORIZED_ACCESS']);
                                    $badgeBg = 'bg-secondary-fixed';
                                    $badgeLabel = 'Success';
                                    if ($isFailure) {
                                        $badgeBg = 'bg-error text-white';
                                        $badgeLabel = $log->action === 'UNAUTHORIZED_ACCESS' ? 'Alert' : 'Critical';
                                    } elseif (str_contains($log->action, 'UPDATE') || str_contains($log->action, 'REPLACED')) {
                                        $badgeBg = 'bg-primary-fixed';
                                        $badgeLabel = 'Info';
                                    }

                                    $userBg = 'bg-secondary-fixed';
                                    if ($log->user && $log->user->isAdmin()) {
                                        $userBg = 'bg-primary-fixed';
                                    } elseif (!$log->user) {
                                        $userBg = 'bg-on-background text-white';
                                    }
                                @endphp
                                <tr class="border-b-4 border-on-background hover:bg-surface-variant transition-colors group">
                                    <td class="p-4 font-mono text-xs">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                                    <td class="p-4 font-label-bold text-xs uppercase {{ $isFailure ? 'text-error' : '' }}">
                                        {{ $log->action }}
                                    </td>
                                    <td class="p-4 flex items-center gap-2 text-xs">
                                        <div class="w-7 h-7 neo-border-sm {{ $userBg }} flex items-center justify-center font-bold text-[10px] uppercase">
                                            {{ strtoupper(substr($log->user?->first_name ?? $log->user?->email ?? 'S', 0, 1)) }}
                                        </div>
                                        <span class="font-bold uppercase">
                                            {{ $log->user ? ($log->user->first_name ? $log->user->first_name . ' ' . $log->user->last_name : $log->user->email) : 'SYSTEM / GUEST' }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-xs font-mono">
                                        <span class="block font-bold">{{ $log->details ?? 'Event protocol executed.' }}</span>
                                        <span class="text-[10px] text-on-surface-variant opacity-75">IP: {{ $log->ip_address ?? '127.0.0.1' }}</span>
                                    </td>
                                    <td class="p-4">
                                        <span class="inline-block px-3 py-1 neo-border-sm {{ $badgeBg }} font-label-bold text-[10px] uppercase">
                                            {{ $badgeLabel }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center uppercase font-headline-md text-on-surface-variant">
                                        NO SYSTEM ACTIVITIES LOGGED YET.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="p-4 bg-surface-container border-t-4 border-on-background">
                    {{ $logs->links() }}
                </div>
            </div>

            <!-- System Stats Footer Bento -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                <div class="neo-border bg-surface p-6 neo-shadow flex justify-between items-center">
                    <div>
                        <p class="font-label-bold uppercase text-xs opacity-70">Total Requests (24H)</p>
                        <p class="font-display-lg text-headline-lg">{{ number_format($totalRequests24H) }}</p>
                    </div>
                    <span class="material-symbols-outlined text-4xl text-primary">data_usage</span>
                </div>
                <div class="neo-border bg-surface p-6 neo-shadow flex justify-between items-center">
                    <div>
                        <p class="font-label-bold uppercase text-xs opacity-70">Failure Rate</p>
                        <p class="font-display-lg text-headline-lg text-error">{{ $failureRate }}%</p>
                    </div>
                    <span class="material-symbols-outlined text-4xl text-error">error</span>
                </div>
                <div class="neo-border bg-on-background p-6 neo-shadow flex justify-between items-center">
                    <div>
                        <p class="font-label-bold uppercase text-xs text-primary-fixed opacity-70">System Integrity</p>
                        <p class="font-display-lg text-headline-lg text-primary-fixed">STABLE</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-secondary-fixed animate-pulse"></div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
