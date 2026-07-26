@extends('layouts.app')

@section('title', 'USER PROFILE - VOLT_TECH')

@section('content')
<div class="max-w-7xl mx-auto px-grid-margin py-8 w-full">
    <!-- Profile Header Banner -->
    <div class="bg-surface border-4 border-on-background shadow-[8px_8px_0px_0px_#000000] p-6 md:p-8 mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 bg-primary-fixed border-4 border-black flex items-center justify-center font-display-lg text-2xl font-bold text-on-background shadow-[4px_4px_0px_0px_#000000]">
                {{ strtoupper(substr($user->first_name ?? $user->email, 0, 1)) }}
            </div>
            <div>
                <h1 class="font-display-lg text-headline-lg uppercase tracking-tight text-on-background">
                    {{ $user->first_name ? $user->first_name . ' ' . $user->last_name : 'USER ACCOUNT' }}
                </h1>
                <p class="text-xs uppercase font-bold text-on-surface-variant font-mono mt-1">
                    EMAIL: {{ $user->email }} | MEMBER SINCE {{ $user->created_at->format('M Y') }}
                </p>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <span class="font-label-bold text-xs uppercase px-4 py-2 bg-secondary-container text-on-secondary-container border-2 border-black shadow-[2px_2px_0px_0px_#000000]">
                ROLE: @hasrole('admin') SYSTEM ADMIN @else CUSTOMER @endhasrole
            </span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-error text-on-error border-2 border-black px-4 py-2 font-button text-xs uppercase hover:bg-black transition-colors shadow-[2px_2px_0px_0px_#000000] cursor-pointer font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">logout</span>
                    LOGOUT
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-secondary-fixed text-on-background p-4 font-button uppercase border-4 border-on-background mb-8 shadow-[6px_6px_0px_0px_#000000]">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-error text-on-error p-4 font-button uppercase border-4 border-on-background mb-8 shadow-[6px_6px_0px_0px_#000000]">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Profile Grid Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-12">
        <!-- 1. Profile Info Form -->
        <div class="bg-surface border-4 border-on-background shadow-[6px_6px_0px_0px_#000000] p-6 md:p-8">
            <h2 class="font-headline-md uppercase text-on-background mb-6 border-b-4 border-on-background pb-3 flex items-center gap-2">
                <span class="material-symbols-outlined">person</span>
                Update Profile Info
            </h2>
            <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-2">
                        <label class="font-label-bold uppercase text-xs">First Name *</label>
                        <input type="text" name="first_name" required value="{{ old('first_name', $user->first_name) }}" class="w-full bg-surface-container-lowest border-2 border-black p-3 font-body-md text-sm focus:outline-none focus:bg-primary-container font-bold" />
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="font-label-bold uppercase text-xs">Last Name *</label>
                        <input type="text" name="last_name" required value="{{ old('last_name', $user->last_name) }}" class="w-full bg-surface-container-lowest border-2 border-black p-3 font-body-md text-sm focus:outline-none focus:bg-primary-container font-bold" />
                    </div>
                </div>
                <div class="flex flex-col gap-2">
                    <label class="font-label-bold uppercase text-xs">Email Address *</label>
                    <input type="email" name="email" required value="{{ old('email', $user->email) }}" class="w-full bg-surface-container-lowest border-2 border-black p-3 font-body-md text-sm focus:outline-none focus:bg-primary-container font-bold" />
                </div>
                <div class="flex flex-col gap-2">
                    <label class="font-label-bold uppercase text-xs">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+1-800-555-VOLT" class="w-full bg-surface-container-lowest border-2 border-black p-3 font-body-md text-sm focus:outline-none focus:bg-primary-container font-bold" />
                </div>
                <button type="submit" class="w-full bg-primary-fixed border-4 border-black text-on-background py-4 font-button uppercase shadow-[4px_4px_0px_0px_#000000] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all cursor-pointer font-bold flex items-center justify-center gap-2 mt-4">
                    <span class="material-symbols-outlined">save</span>
                    SAVE PROFILE INFO
                </button>
            </form>
        </div>

        <!-- 2. Security & Password Change Form -->
        <div class="bg-surface border-4 border-on-background shadow-[6px_6px_0px_0px_#000000] p-6 md:p-8">
            <h2 class="font-headline-md uppercase text-on-background mb-6 border-b-4 border-on-background pb-3 flex items-center gap-2">
                <span class="material-symbols-outlined">lock</span>
                Security & Password
            </h2>
            <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
                @csrf
                <div class="flex flex-col gap-2">
                    <label class="font-label-bold uppercase text-xs">Current Password *</label>
                    <input type="password" name="current_password" required placeholder="••••••••" class="w-full bg-surface-container-lowest border-2 border-black p-3 font-body-md text-sm focus:outline-none focus:bg-primary-container" />
                </div>
                <div class="flex flex-col gap-2">
                    <label class="font-label-bold uppercase text-xs">New Password *</label>
                    <input type="password" name="password" required placeholder="MINIMUM 6 CHARACTERS" class="w-full bg-surface-container-lowest border-2 border-black p-3 font-body-md text-sm focus:outline-none focus:bg-primary-container" />
                </div>
                <div class="flex flex-col gap-2">
                    <label class="font-label-bold uppercase text-xs">Confirm New Password *</label>
                    <input type="password" name="password_confirmation" required placeholder="REPEAT NEW PASSWORD" class="w-full bg-surface-container-lowest border-2 border-black p-3 font-body-md text-sm focus:outline-none focus:bg-primary-container" />
                </div>
                <button type="submit" class="w-full bg-secondary-fixed border-4 border-black text-on-background py-4 font-button uppercase shadow-[4px_4px_0px_0px_#000000] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all cursor-pointer font-bold flex items-center justify-center gap-2 mt-4">
                    <span class="material-symbols-outlined">key</span>
                    CHANGE PASSWORD
                </button>
            </form>
        </div>
    </div>

    <!-- 3. User Order History Table -->
    <div class="bg-surface border-4 border-on-background shadow-[8px_8px_0px_0px_#000000]">
        <div class="p-6 bg-inverse-on-surface border-b-4 border-on-background flex justify-between items-center">
            <h2 class="font-headline-md uppercase flex items-center gap-2">
                <span class="material-symbols-outlined">receipt_long</span>
                My Order History ({{ count($orders) }})
            </h2>
            <a href="{{ route('track.order') }}" class="bg-surface border-2 border-black px-4 py-1 text-xs font-button uppercase hover:bg-black hover:text-white transition-colors font-bold">
                TRACK AN ORDER
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b-4 border-on-background bg-surface-variant">
                        <th class="p-4 font-label-bold uppercase">Tracking Reference</th>
                        <th class="p-4 font-label-bold uppercase">Purchased Hardware</th>
                        <th class="p-4 font-label-bold uppercase">Total Amount</th>
                        <th class="p-4 font-label-bold uppercase">Status</th>
                        <th class="p-4 font-label-bold uppercase">Date</th>
                        <th class="p-4 font-label-bold uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="font-body-md">
                    @forelse($orders as $order)
                        <tr class="border-b-2 border-on-background hover:bg-surface-container-low transition-colors">
                            <td class="p-4 font-bold font-mono text-sm">#{{ $order->tracking_reference }}</td>
                            <td class="p-4 text-xs font-bold uppercase">
                                @foreach($order->orderItems as $item)
                                    <div>• {{ $item->product?->name ?? 'Hardware Item' }} (x{{ $item->quantity }})</div>
                                @endforeach
                            </td>
                            <td class="p-4 font-bold">
                                ${{ number_format($order->total_amount, 2) }}
                                @if($order->refunded_amount > 0)
                                    <span class="block text-[10px] text-error font-bold uppercase">REFUNDED: -${{ number_format($order->refunded_amount, 2) }}</span>
                                @endif
                            </td>
                            <td class="p-4">
                                @php
                                    $statusBg = 'bg-primary-container';
                                    if ($order->status === 'DELIVERED') $statusBg = 'bg-secondary-fixed';
                                    if ($order->status === 'CANCELLED') $statusBg = 'bg-error text-on-error';
                                    if ($order->status === 'IN_TRANSIT') $statusBg = 'bg-tertiary-container';
                                @endphp
                                <span class="font-label-bold text-xs uppercase px-3 py-1 border-2 border-black shadow-[2px_2px_0px_0px_#000000] {{ $statusBg }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="p-4 text-xs font-mono uppercase">{{ $order->created_at->format('Y-m-d H:i') }}</td>
                            <td class="p-4">
                                <a href="{{ route('track.order', ['reference' => $order->tracking_reference]) }}" class="bg-primary-fixed border-2 border-black px-3 py-1 font-button text-xs uppercase hover:bg-black hover:text-white transition-colors flex items-center gap-1 font-bold w-max">
                                    <span class="material-symbols-outlined text-xs">local_shipping</span>
                                    TRACK
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center uppercase font-headline-md text-on-surface-variant">
                                YOU HAVE NO PLACED ORDERS YET.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
