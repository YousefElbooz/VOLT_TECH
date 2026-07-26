@extends('layouts.app')

@section('title', 'CHECKOUT | VOLT_TECH')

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
    .neo-button-active:active {
        transform: translate(4px, 4px);
        box-shadow: 2px 2px 0px 0px #000000;
    }
    .neo-border {
        border: 4px solid #000000;
    }
    input:focus {
        outline: none;
        background-color: #ffff00 !important;
    }
    .custom-radio:checked + label {
        background-color: #a8f928;
        border-color: #000000;
    }
</style>
@endpush

@section('content')
<main class="max-w-7xl mx-auto px-grid-margin py-stack-lg min-h-screen">
    <h1 class="font-display-lg text-display-lg-mobile md:text-display-lg uppercase mb-stack-lg italic">Checkout</h1>

    <form action="{{ route('checkout.payment') }}" method="GET">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
            <!-- Left Column: Shipping -->
            <div class="lg:col-span-7 space-y-stack-lg">
                <!-- Shipping Address Form -->
                <section class="neo-border bg-white p-stack-md neo-shadow">
                    <h2 class="font-headline-md text-headline-md uppercase mb-stack-md flex items-center gap-2">
                        <span class="material-symbols-outlined" data-icon="local_shipping">local_shipping</span>
                        Shipping Address
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
                        <div class="md:col-span-2">
                            <label class="block font-label-bold uppercase mb-2">Full Name</label>
                            <input name="full_name" value="{{ old('full_name', auth()->user()->name ?? '') }}" class="w-full neo-border p-4 font-body-md placeholder:text-outline-variant focus:ring-0 transition-colors" placeholder="YOUR FULL NAME" type="text" required />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-label-bold uppercase mb-2">Email Address</label>
                            <input name="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="w-full neo-border p-4 font-body-md placeholder:text-outline-variant focus:ring-0 transition-colors" placeholder="YOUR EMAIL ADDRESS" type="email" required />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-label-bold uppercase mb-2">Phone Number</label>
                            <input name="phone" value="{{ old('phone') }}" class="w-full neo-border p-4 font-body-md placeholder:text-outline-variant focus:ring-0 transition-colors" placeholder="+1 (555) 000-0000" type="text" required />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-label-bold uppercase mb-2">Address</label>
                            <input name="address" value="{{ old('address') }}" class="w-full neo-border p-4 font-body-md placeholder:text-outline-variant focus:ring-0 transition-colors" placeholder="123 MAIN STREET" type="text" required />
                        </div>
                        <div>
                            <label class="block font-label-bold uppercase mb-2">City</label>
                            <input name="city" value="{{ old('city') }}" class="w-full neo-border p-4 font-body-md placeholder:text-outline-variant focus:ring-0 transition-colors" placeholder="CITY NAME" type="text" required />
                        </div>
                        <div>
                            <label class="block font-label-bold uppercase mb-2">Zip Code</label>
                            <input name="zip_code" value="{{ old('zip_code') }}" class="w-full neo-border p-4 font-body-md placeholder:text-outline-variant focus:ring-0 transition-colors" placeholder="10001" type="text" required />
                        </div>
                    </div>
                </section>

                <!-- Shipping Method Selection -->
                <section class="neo-border bg-white p-stack-md neo-shadow">
                    <h2 class="font-headline-md text-headline-md uppercase mb-stack-md flex items-center gap-2">
                        <span class="material-symbols-outlined" data-icon="speed">speed</span>
                        Shipping Method
                    </h2>
                    <div class="grid grid-cols-1 gap-4">
                        <div class="relative">
                            <input checked class="hidden peer" id="standard" name="shipping" type="radio" value="standard" onchange="updateShipping(0)" />
                            <label class="flex justify-between items-center p-6 neo-border cursor-pointer transition-all neo-shadow-sm hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] peer-checked:bg-primary-container peer-checked:translate-x-1 peer-checked:translate-y-1 peer-checked:shadow-[2px_2px_0px_0px_#000000]" for="standard">
                                <div class="flex items-center gap-4">
                                    <span class="material-symbols-outlined" data-icon="package_2">package_2</span>
                                    <div>
                                        <p class="font-button uppercase">Standard</p>
                                        <p class="text-sm opacity-70">5-7 Business Days</p>
                                    </div>
                                </div>
                                <span class="font-bold">FREE</span>
                            </label>
                        </div>
                        <div class="relative">
                            <input class="hidden peer" id="express" name="shipping" type="radio" value="express" onchange="updateShipping(19)" />
                            <label class="flex justify-between items-center p-6 neo-border cursor-pointer transition-all neo-shadow-sm hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] peer-checked:bg-primary-container peer-checked:translate-x-1 peer-checked:translate-y-1 peer-checked:shadow-[2px_2px_0px_0px_#000000]" for="express">
                                <div class="flex items-center gap-4">
                                    <span class="material-symbols-outlined" data-icon="bolt">bolt</span>
                                    <div>
                                        <p class="font-button uppercase">Express</p>
                                        <p class="text-sm opacity-70">2-3 Business Days</p>
                                    </div>
                                </div>
                                <span class="font-bold">$19.00</span>
                            </label>
                        </div>
                        <div class="relative">
                            <input class="hidden peer" id="overnight" name="shipping" type="radio" value="overnight" onchange="updateShipping(45)" />
                            <label class="flex justify-between items-center p-6 neo-border cursor-pointer transition-all neo-shadow-sm hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] peer-checked:bg-primary-container peer-checked:translate-x-1 peer-checked:translate-y-1 peer-checked:shadow-[2px_2px_0px_0px_#000000]" for="overnight">
                                <div class="flex items-center gap-4">
                                    <span class="material-symbols-outlined" data-icon="rocket_launch">rocket_launch</span>
                                    <div>
                                        <p class="font-button uppercase">Overnight</p>
                                        <p class="text-sm opacity-70">Next Business Day</p>
                                    </div>
                                </div>
                                <span class="font-bold">$45.00</span>
                            </label>
                        </div>
                    </div>
                </section>

                <!-- Additional Security Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                    <div class="neo-border bg-on-background text-white p-6 -rotate-1 hover:rotate-0 transition-transform">
                        <span class="material-symbols-outlined text-primary-fixed mb-2" data-icon="lock">lock</span>
                        <p class="font-button uppercase text-sm">Encrypted Connection</p>
                        <p class="text-xs opacity-60">Your data is harder to crack than our competitors' screens.</p>
                    </div>
                    <div class="neo-border bg-secondary-container text-on-secondary-container p-6 rotate-1 hover:rotate-0 transition-transform">
                        <span class="material-symbols-outlined mb-2" data-icon="verified">verified</span>
                        <p class="font-button uppercase text-sm">Authentic Tech</p>
                        <p class="text-xs opacity-60">Verified hardware only. No knock-offs, no regrets.</p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <aside class="lg:col-span-5 sticky top-28">
                <div class="neo-border bg-white p-stack-md neo-shadow space-y-stack-md">
                    <h2 class="font-headline-md text-headline-md uppercase border-b-4 border-on-background pb-4">Order Summary</h2>
                    
                    <!-- Item List -->
                    <div class="space-y-4">
                        @if(!empty($cart) && count($cart) > 0)
                            @php $calcSubtotal = 0; @endphp
                            @foreach($cart as $item)
                                @php $calcSubtotal += $item['price'] * $item['quantity']; @endphp
                                <div class="flex gap-4 items-center">
                                    <div class="w-20 h-20 neo-border bg-surface flex-shrink-0 flex items-center justify-center overflow-hidden">
                                        @if(!empty($item['image']))
                                            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" />
                                        @else
                                            <div class="w-full h-full bg-[#222222] text-[#eaea00] flex items-center justify-center p-1 text-xs font-bold text-center uppercase">{{ $item['name'] }}</div>
                                        @endif
                                    </div>
                                    <div class="flex-grow">
                                        <p class="font-button uppercase text-sm">{{ $item['name'] }}</p>
                                        <p class="text-xs text-on-surface-variant">Qty: {{ $item['quantity'] }}</p>
                                        <p class="font-bold">${{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            @php $calcSubtotal = 548.00; @endphp
                            <div class="flex gap-4 items-center">
                                <div class="w-20 h-20 neo-border bg-surface flex-shrink-0">
                                    <img class="w-full h-full object-cover" data-alt="Futuristic mechanical gaming keyboard" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAR_GC7ddasO6GZIH9GcmeBSSlDEA8ejhgvDcdJyWxJ54TjpDCht0InYS4RN1FU0iAcFRM3m5RfjH6xBI1ugws5gRmW3TUUINEsvYUG7kwfSqq9Jw-O7pZJnF4sWiEE66NUKPqEs2WWinwqDJ5KiwrHTkoB2yv8yxFMusXeNi2ttvohdrLfOz40I2pRM7EsLnRlTDGBqPpjmj16N0dvtY9iBJuf8vwyolWVvua3R_lRACIueOFM5MHdow" />
                                </div>
                                <div class="flex-grow">
                                    <p class="font-button uppercase text-sm">VOLT_KEY PRO X</p>
                                    <p class="text-xs text-on-surface-variant">Qty: 1</p>
                                    <p class="font-bold">$199.00</p>
                                </div>
                            </div>
                            <div class="flex gap-4 items-center">
                                <div class="w-20 h-20 neo-border bg-surface flex-shrink-0">
                                    <img class="w-full h-full object-cover" data-alt="High performance noise-canceling headphones" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCyLT2DX6KsK_0XgwY9cuQfzgRXOy6VIKIr_WrVfRD1qly6pDyGy2N41CBrU2A2WIiatlhrpTYhegkkO2X_-VtFO132awmaYKA7VmEcSe728_9InlEA3AkXW5LAdPvyFThuXiHkwFGjJ1yehHNkPGhQJo1ySVGuwUgSgv6RXozNvbgrKHF4oKA6_OnsoT6TqV_rafkJ2jATDVKf9g3sfEhrfZ8uc1p7VTvFGdjARDsWbZeDdvatjZSUFg" />
                                </div>
                                <div class="flex-grow">
                                    <p class="font-button uppercase text-sm">VOLT_EARS V2</p>
                                    <p class="text-xs text-on-surface-variant">Qty: 1</p>
                                    <p class="font-bold">$349.00</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    @php
                        $tax = $calcSubtotal * 0.08;
                        $total = $calcSubtotal + $tax;
                    @endphp

                    <!-- Totals -->
                    <div class="border-t-4 border-on-background pt-4 space-y-2">
                        <div class="flex justify-between font-body-md">
                            <span class="uppercase">Subtotal</span>
                            <span id="subtotal-val">${{ number_format($calcSubtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between font-body-md">
                            <span class="uppercase">Shipping</span>
                            <span id="shipping-display" class="text-secondary font-bold">FREE</span>
                        </div>
                        <div class="flex justify-between font-body-md">
                            <span class="uppercase">Tax (Estimated)</span>
                            <span id="tax-val">${{ number_format($tax, 2) }}</span>
                        </div>
                        <div class="flex justify-between font-headline-md text-headline-md uppercase pt-4">
                            <span>Total</span>
                            <span id="total-val" class="bg-primary-container px-2 border-2 border-black">${{ number_format($total, 2) }}</span>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <button type="submit" class="w-full bg-secondary-fixed text-on-secondary-fixed neo-border neo-shadow py-6 font-display-lg text-headline-md uppercase italic hover:bg-secondary transition-all neo-button-active flex items-center justify-center gap-3 group">
                        Continue to Payment
                        <span class="material-symbols-outlined group-hover:translate-x-2 transition-transform" data-icon="arrow_forward">arrow_forward</span>
                    </button>
                    <p class="text-[10px] uppercase text-center font-bold tracking-widest opacity-50">Secure Transaction Provided by VOLT_SAFE</p>
                </div>
            </aside>
        </div>
    </form>
</main>
@endsection

@push('scripts')
<script>
    const subtotal = {{ $calcSubtotal }};
    const taxRate = 0.08;

    function updateShipping(cost) {
        const shippingDisplay = document.getElementById('shipping-display');
        const taxVal = document.getElementById('tax-val');
        const totalVal = document.getElementById('total-val');

        if (cost === 0) {
            shippingDisplay.innerText = 'FREE';
            shippingDisplay.className = 'text-secondary font-bold';
        } else {
            shippingDisplay.innerText = '$' + cost.toFixed(2);
            shippingDisplay.className = 'font-bold';
        }

        const tax = subtotal * taxRate;
        const total = subtotal + cost + tax;

        taxVal.innerText = '$' + tax.toFixed(2);
        totalVal.innerText = '$' + total.toFixed(2);
    }

    document.querySelectorAll('button, label').forEach(el => {
        el.addEventListener('mousedown', () => {
            if (el.classList.contains('neo-shadow')) {
                el.style.transform = 'translate(4px, 4px)';
                el.style.boxShadow = '2px 2px 0px 0px #000000';
            } else if (el.classList.contains('neo-shadow-sm')) {
                el.style.transform = 'translate(2px, 2px)';
                el.style.boxShadow = '1px 1px 0px 0px #000000';
            }
        });
        el.addEventListener('mouseup', () => {
            el.style.transform = '';
            el.style.boxShadow = '';
        });
        el.addEventListener('mouseleave', () => {
            el.style.transform = '';
            el.style.boxShadow = '';
        });
    });
</script>
@endpush
