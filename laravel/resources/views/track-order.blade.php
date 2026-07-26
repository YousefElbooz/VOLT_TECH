@extends('layouts.app')

@section('title', 'TRACK ORDER | VOLT_TECH')

@push('styles')
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
    .neo-shadow {
        box-shadow: 6px 6px 0px 0px #000000;
    }
    .neo-shadow-sm {
        box-shadow: 4px 4px 0px 0px #000000;
    }
    .neo-border {
        border: 4px solid #000000;
    }
    .neo-button-active:active {
        transform: translate(4px, 4px);
        box-shadow: 2px 2px 0px 0px #000000;
    }
    input:focus {
        outline: none;
        background-color: #ffff00 !important;
    }
</style>
@endpush

@section('content')
<main class="max-w-7xl mx-auto px-grid-margin py-stack-lg min-h-screen">
    
    @if(session('success'))
        <div class="bg-secondary-container text-on-secondary-container p-4 mb-stack-lg neo-border neo-shadow font-headline-md uppercase flex items-center gap-3">
            <span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
            <div>
                <p class="font-bold text-lg">{{ session('success') }}</p>
                <p class="text-xs uppercase opacity-80 mt-0.5">YOUR PAYMENT WAS APPROVED. NO REFUNDS. NO REGRETS.</p>
            </div>
        </div>
    @endif

    @guest
        <!-- Account Prompt for Unauthenticated Visitors -->
        <div class="bg-primary-container text-on-primary-container p-4 mb-stack-lg neo-border neo-shadow flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-3xl">account_circle</span>
                <div>
                    <p class="font-button uppercase text-sm">TRACKING MULTIPLE ORDERS?</p>
                    <p class="text-xs uppercase opacity-80">SIGN IN OR CREATE AN ACCOUNT TO VIEW ALL YOUR ORDERS IN ONE PLACE.</p>
                </div>
            </div>
            <a href="{{ route('login') }}" class="bg-on-background text-primary-fixed border-2 border-black px-6 py-3 font-button text-xs uppercase neo-shadow-sm hover:translate-x-0.5 hover:translate-y-0.5 transition-all">
                SIGN IN / REGISTER
            </a>
        </div>
    @endguest

    <!-- Page Title & Controls Bar -->
    <div class="bg-surface neo-border neo-shadow p-stack-md mb-stack-lg space-y-4">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="font-display-lg text-display-lg-mobile md:text-headline-lg uppercase italic mb-1">
                    PACKAGE_LOCATION_<span class="text-tertiary">RADAR</span>
                </h1>
                <p class="font-body-md text-on-surface-variant uppercase text-xs font-semibold tracking-wider">
                    ENTER A TRACKING REFERENCE CODE OR VIEW ALL YOUR ORDERS BELOW.
                </p>
            </div>

            @auth
                @if(isset($userOrders) && $userOrders->count() > 0)
                    <div class="flex gap-2">
                        <a href="{{ route('track.order', ['view' => 'all']) }}" class="bg-secondary-fixed text-on-secondary-fixed neo-border neo-shadow-sm px-4 py-2 font-button text-xs uppercase hover:bg-secondary transition-all flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">format_list_bulleted</span>
                            ALL MY ORDERS ({{ $userOrders->count() }})
                        </a>
                    </div>
                @endif
            @endauth
        </div>

        <form action="{{ route('track.order') }}" method="GET" class="flex flex-col sm:flex-row gap-4 pt-2">
            <div class="flex-grow relative">
                <input type="text" name="tracking" value="{{ $trackingQuery ?? '' }}" placeholder="ENTER TRACKING REF (e.g. VOLT-89421-X OR EMAIL)" class="w-full neo-border p-4 font-button uppercase focus:ring-0 placeholder:opacity-50" />
            </div>
            <button type="submit" class="bg-primary-container text-on-background neo-border neo-shadow px-8 py-4 font-display-lg text-button uppercase italic hover:bg-secondary-fixed transition-all neo-button-active flex items-center justify-center gap-2">
                <span class="material-symbols-outlined">search</span>
                SEARCH_PACKAGE
            </button>
        </form>
    </div>

    @auth
        <!-- All User Orders Listing Section -->
        @if($showAll || (isset($userOrders) && $userOrders->count() > 1 && empty($trackingQuery)))
            <div class="neo-border bg-white p-stack-md neo-shadow mb-stack-lg">
                <div class="flex justify-between items-center border-b-4 border-on-background pb-3 mb-stack-md">
                    <h2 class="font-headline-md text-headline-md uppercase flex items-center gap-2">
                        <span class="material-symbols-outlined text-2xl">orders</span>
                        MY ORDER HISTORY ({{ $userOrders->count() }})
                    </h2>
                    <span class="text-xs font-bold uppercase opacity-60">{{ auth()->user()->email }}</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-on-background text-primary-fixed font-button uppercase text-xs">
                                <th class="p-3 border-2 border-black">TRACKING REF</th>
                                <th class="p-3 border-2 border-black">DATE</th>
                                <th class="p-3 border-2 border-black">TOTAL</th>
                                <th class="p-3 border-2 border-black">METHOD</th>
                                <th class="p-3 border-2 border-black">STATUS</th>
                                <th class="p-3 border-2 border-black">ACTION</th>
                            </tr>
                        </thead>
                        <tbody class="font-body-md text-sm">
                            @foreach($userOrders as $uOrder)
                                <tr class="border-b-2 border-black hover:bg-surface-container transition-colors {{ (isset($selectedOrder) && $selectedOrder->id == $uOrder->id) ? 'bg-primary-container/30' : '' }}">
                                    <td class="p-3 font-bold uppercase font-mono text-primary">
                                        {{ $uOrder->tracking_reference }}
                                    </td>
                                    <td class="p-3 text-xs opacity-80 uppercase">
                                        {{ $uOrder->created_at ? $uOrder->created_at->format('M d, Y') : 'TODAY' }}
                                    </td>
                                    <td class="p-3 font-bold">
                                        ${{ number_format($uOrder->total_amount, 2) }}
                                    </td>
                                    <td class="p-3 text-xs font-button uppercase">
                                        {{ $uOrder->payment_method }}
                                    </td>
                                    <td class="p-3">
                                        <span class="bg-secondary-fixed text-on-secondary-fixed font-button text-[10px] uppercase px-2 py-1 border border-black">
                                            {{ str_replace('_', ' ', $uOrder->status) }}
                                        </span>
                                    </td>
                                    <td class="p-3">
                                        <a href="{{ route('track.order', ['tracking' => $uOrder->tracking_reference]) }}" class="inline-flex items-center gap-1 bg-black text-white px-3 py-1 font-button text-xs uppercase hover:bg-tertiary transition-colors">
                                            TRACK <span class="material-symbols-outlined text-xs">arrow_forward</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endauth

    @if($selectedOrder)
        <!-- Detailed Tracker View for Selected Order -->
        <div class="space-y-stack-lg">
            <!-- Order Header Banner -->
            <div class="bg-on-background text-white neo-border neo-shadow p-stack-md flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <span class="text-xs uppercase text-primary-fixed tracking-widest font-bold block mb-1">LIVE SHIPMENT REF</span>
                    <h2 class="font-display-lg text-headline-lg uppercase italic text-primary-fixed">{{ $selectedOrder->tracking_reference ?? 'VOLT-89421-X' }}</h2>
                    <p class="text-xs opacity-75 uppercase mt-1">Placed on {{ $selectedOrder->created_at ? $selectedOrder->created_at->format('M d, Y @ H:i T') : now()->format('M d, Y @ H:i T') }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="bg-secondary-fixed text-on-secondary-fixed font-button uppercase px-4 py-2 neo-border text-sm">
                        STATUS: {{ str_replace('_', ' ', $selectedOrder->status ?? 'IN_TRANSIT') }}
                    </span>
                    <span class="bg-primary-container text-on-background font-button uppercase px-4 py-2 neo-border text-sm">
                        EST. ARRIVAL: {{ now()->addDays(2)->format('M d, Y') }}
                    </span>
                </div>
            </div>

            <!-- Visual Progress Stepper -->
            <div class="neo-border bg-white p-stack-md neo-shadow">
                <h3 class="font-headline-md text-headline-md uppercase border-b-4 border-on-background pb-3 mb-stack-md flex items-center gap-2">
                    <span class="material-symbols-outlined">local_shipping</span>
                    SHIPMENT PROGRESSION
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Step 1 -->
                    <div class="neo-border bg-secondary-fixed p-4 flex flex-col justify-between h-32 relative">
                        <div class="flex justify-between items-center">
                            <span class="font-button text-xs uppercase bg-black text-white px-2 py-0.5">STEP 01</span>
                            <span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        </div>
                        <div>
                            <p class="font-headline-md text-sm uppercase">ORDER PLACED</p>
                            <p class="text-xs opacity-75">Received & Processing</p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="neo-border bg-secondary-fixed p-4 flex flex-col justify-between h-32 relative">
                        <div class="flex justify-between items-center">
                            <span class="font-button text-xs uppercase bg-black text-white px-2 py-0.5">STEP 02</span>
                            <span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">verified</span>
                        </div>
                        <div>
                            <p class="font-headline-md text-sm uppercase">PAYMENT VERIFIED</p>
                            <p class="text-xs opacity-75">256-Bit Authorized</p>
                        </div>
                    </div>

                    <!-- Step 3 (Active) -->
                    <div class="neo-border bg-primary-container p-4 flex flex-col justify-between h-32 relative shadow-[4px_4px_0px_0px_#000000]">
                        <div class="flex justify-between items-center">
                            <span class="font-button text-xs uppercase bg-black text-white px-2 py-0.5">STEP 03</span>
                            <span class="material-symbols-outlined text-2xl animate-bounce">local_shipping</span>
                        </div>
                        <div>
                            <p class="font-headline-md text-sm uppercase font-bold">IN TRANSIT</p>
                            <p class="text-xs opacity-75">Out for Express Courier</p>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="neo-border bg-surface-container-low p-4 flex flex-col justify-between h-32 opacity-60">
                        <div class="flex justify-between items-center">
                            <span class="font-button text-xs uppercase bg-black text-white px-2 py-0.5">STEP 04</span>
                            <span class="material-symbols-outlined text-2xl">package_2</span>
                        </div>
                        <div>
                            <p class="font-headline-md text-sm uppercase">DELIVERED</p>
                            <p class="text-xs opacity-75">Pending Arrival</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Two-Column Detail View -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
                <!-- Left Column: Timeline & Items -->
                <div class="lg:col-span-7 space-y-stack-lg">
                    <!-- Tracking Activity Timeline -->
                    <div class="neo-border bg-white p-stack-md neo-shadow">
                        <h3 class="font-headline-md text-headline-md uppercase border-b-4 border-on-background pb-3 mb-stack-md flex items-center gap-2">
                            <span class="material-symbols-outlined">history</span>
                            DISPATCH LOG TIMELINE
                        </h3>

                        <div class="space-y-4">
                            @if(isset($selectedOrder->histories) && count($selectedOrder->histories) > 0)
                                @foreach($selectedOrder->histories as $history)
                                    <div class="flex gap-4 items-start border-l-4 border-black pl-4 py-1">
                                        <span class="material-symbols-outlined text-secondary font-bold" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                        <div>
                                            <p class="font-button uppercase text-sm">{{ str_replace('_', ' ', $history->status) }}</p>
                                            <p class="text-xs text-on-surface-variant">{{ $history->notes }}</p>
                                            <span class="text-[10px] text-gray-500 uppercase">{{ $history->created_at ? $history->created_at->format('M d, H:i T') : now()->format('M d, H:i T') }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="flex gap-4 items-start border-l-4 border-black pl-4 py-1">
                                    <span class="material-symbols-outlined text-secondary font-bold" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                    <div>
                                        <p class="font-button uppercase text-sm">DISPATCHED TO LOGISTICS HUB</p>
                                        <p class="text-xs text-on-surface-variant">Package processed and scanned at Cyber Hub Sector 7.</p>
                                        <span class="text-[10px] text-gray-500 uppercase">{{ now()->format('M d, H:i T') }}</span>
                                    </div>
                                </div>
                                <div class="flex gap-4 items-start border-l-4 border-black pl-4 py-1">
                                    <span class="material-symbols-outlined text-secondary font-bold" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                    <div>
                                        <p class="font-button uppercase text-sm">PAYMENT CLEARANCE VERIFIED</p>
                                        <p class="text-xs text-on-surface-variant">256-Bit encrypted transaction cleared with zero flags.</p>
                                        <span class="text-[10px] text-gray-500 uppercase">{{ now()->subMinutes(15)->format('M d, H:i T') }}</span>
                                    </div>
                                </div>
                                <div class="flex gap-4 items-start border-l-4 border-black pl-4 py-1">
                                    <span class="material-symbols-outlined text-secondary font-bold" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                    <div>
                                        <p class="font-button uppercase text-sm">ORDER REGISTERED</p>
                                        <p class="text-xs text-on-surface-variant">Order placed into Volt Core Automated Fulfillment queue.</p>
                                        <span class="text-[10px] text-gray-500 uppercase">{{ now()->subMinutes(30)->format('M d, H:i T') }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Items in Package -->
                    <div class="neo-border bg-white p-stack-md neo-shadow">
                        <h3 class="font-headline-md text-headline-md uppercase border-b-4 border-on-background pb-3 mb-stack-md flex items-center gap-2">
                            <span class="material-symbols-outlined">inventory_2</span>
                            ITEMS IN SHIPMENT
                        </h3>

                        <div class="space-y-4">
                            @if(isset($selectedOrder->orderItems) && count($selectedOrder->orderItems) > 0)
                                @foreach($selectedOrder->orderItems as $item)
                                    <div class="flex gap-4 items-center border-b-2 border-surface-container-high pb-3">
                                        <div class="w-16 h-16 neo-border bg-surface-container flex-shrink-0 flex items-center justify-center overflow-hidden">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover" />
                                            @else
                                                <span class="material-symbols-outlined text-2xl">hardware</span>
                                            @endif
                                        </div>
                                        <div class="flex-grow">
                                            <p class="font-button uppercase text-sm">{{ $item->product ? $item->product->name : 'VOLT HARDWARE COMPONENT' }}</p>
                                            <p class="text-xs text-on-surface-variant">Qty: {{ $item->quantity }}</p>
                                        </div>
                                        <span class="font-bold text-sm">${{ number_format($item->price * $item->quantity, 2) }}</span>
                                    </div>
                                @endforeach
                            @else
                                <div class="flex gap-4 items-center border-b-2 border-surface-container-high pb-3">
                                    <div class="w-16 h-16 neo-border bg-surface flex-shrink-0 overflow-hidden">
                                        <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAR_GC7ddasO6GZIH9GcmeBSSlDEA8ejhgvDcdJyWxJ54TjpDCht0InYS4RN1FU0iAcFRM3m5RfjH6xBI1ugws5gRmW3TUUINEsvYUG7kwfSqq9Jw-O7pZJnF4sWiEE66NUKPqEs2WWinwqDJ5KiwrHTkoB2yv8yxFMusXeNi2ttvohdrLfOz40I2pRM7EsLnRlTDGBqPpjmj16N0dvtY9iBJuf8vwyolWVvua3R_lRACIueOFM5MHdow" />
                                    </div>
                                    <div class="flex-grow">
                                        <p class="font-button uppercase text-sm">VOLT_KEY PRO X</p>
                                        <p class="text-xs text-on-surface-variant">Qty: 1</p>
                                    </div>
                                    <span class="font-bold text-sm">$199.00</span>
                                </div>
                                <div class="flex gap-4 items-center">
                                    <div class="w-16 h-16 neo-border bg-surface flex-shrink-0 overflow-hidden">
                                        <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCyLT2DX6KsK_0XgwY9cuQfzgRXOy6VIKIr_WrVfRD1qly6pDyGy2N41CBrU2A2WIiatlhrpTYhegkkO2X_-VtFO132awmaYKA7VmEcSe728_9InlEA3AkXW5LAdPvyFThuXiHkwFGjJ1yehHNkPGhQJo1ySVGuwUgSgv6RXozNvbgrKHF4oKA6_OnsoT6TqV_rafkJ2jATDVKf9g3sfEhrfZ8uc1p7VTvFGdjARDsWbZeDdvatjZSUFg" />
                                    </div>
                                    <div class="flex-grow">
                                        <p class="font-button uppercase text-sm">VOLT_EARS V2</p>
                                        <p class="text-xs text-on-surface-variant">Qty: 1</p>
                                    </div>
                                    <span class="font-bold text-sm">$349.00</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right Column: Shipping & Receiver Info -->
                <div class="lg:col-span-5 space-y-stack-lg">
                    <!-- Delivery Information -->
                    <div class="neo-border bg-tertiary-container p-stack-md neo-shadow">
                        <h3 class="font-headline-md text-headline-md uppercase border-b-4 border-on-background pb-3 mb-stack-md flex items-center gap-2">
                            <span class="material-symbols-outlined">distance</span>
                            DESTINATION INFO
                        </h3>

                        <div class="space-y-3 font-body-md text-sm">
                            <div>
                                <span class="font-button text-xs uppercase opacity-60 block">RECIPIENT EMAIL</span>
                                <p class="font-bold uppercase">{{ $selectedOrder->customer_email ?? (auth()->user()->email ?? 'CUSTOMER@VOLTTECH.COM') }}</p>
                            </div>
                            <div>
                                <span class="font-button text-xs uppercase opacity-60 block">DELIVERY ADDRESS</span>
                                <p class="font-bold uppercase">{{ $selectedOrder->shipping_address ?? '123 MAIN STREET' }}</p>
                                <p class="font-bold uppercase">{{ $selectedOrder->city ?? 'CYBER CITY' }}, {{ $selectedOrder->zip_code ?? '10001' }}</p>
                            </div>
                            <div>
                                <span class="font-button text-xs uppercase opacity-60 block">PAYMENT METHOD</span>
                                <p class="font-bold uppercase text-secondary flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">verified</span>
                                    {{ $selectedOrder->payment_method ?? 'CREDIT_CARD' }} (AUTHORIZED)
                                </p>
                            </div>
                            <div class="pt-3 border-t-2 border-on-background flex justify-between items-center">
                                <span class="font-button uppercase">TOTAL PAID</span>
                                <span class="font-headline-md text-headline-md bg-primary-container px-2 border-2 border-black">${{ number_format($selectedOrder->total_amount ?? 591.84, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Support & Action Box -->
                    <div class="neo-border bg-white p-stack-md neo-shadow text-center space-y-4">
                        <span class="material-symbols-outlined text-4xl text-primary">headset_mic</span>
                        <h4 class="font-headline-md text-sm uppercase">NEED DISPATCH ASSISTANCE?</h4>
                        <p class="text-xs text-on-surface-variant uppercase">Our Volt Core support is available 24/7. No refunds. No regrets.</p>
                        <div class="flex flex-col gap-2 pt-2">
                            <a href="{{ route('shop') }}" class="w-full bg-secondary-fixed text-on-secondary-fixed neo-border neo-shadow py-3 font-button text-button uppercase hover:bg-secondary transition-all neo-button-active">
                                CONTINUE SHOPPING
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- No Order Found Card -->
        <div class="neo-border bg-white p-stack-lg neo-shadow text-center space-y-4">
            <span class="material-symbols-outlined text-6xl text-error">search_off</span>
            <h2 class="font-headline-md text-headline-md uppercase">NO SHIPMENT FOUND</h2>
            <p class="font-body-md text-on-surface-variant max-w-md mx-auto">We couldn't locate any order associated with "{{ $trackingQuery }}". Please verify your reference number or email.</p>
            <a href="{{ route('shop') }}" class="inline-block bg-primary-fixed border-4 border-black px-6 py-3 font-button uppercase neo-shadow hover:translate-x-1 hover:translate-y-1 transition-all">
                RETURN TO ARSENAL
            </a>
        </div>
    @endif

</main>
@endsection
